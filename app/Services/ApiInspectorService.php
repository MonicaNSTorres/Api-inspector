<?php

namespace App\Services;

use App\Data\ApiAnalysisResult;
use App\Data\ApiRequestData;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

class ApiInspectorService
{
    public function __construct(
        private readonly UrlNormalizer $urlNormalizer,
        private readonly JsonInspector $jsonInspector,
        private readonly ResponseScorer $responseScorer,
    ) {}

    public function analyze(ApiRequestData $requestData): ApiAnalysisResult
    {
        $normalizedUrl = $this->urlNormalizer->normalize($requestData->url);

        $client = new Client([
            'timeout' => 15,
            'http_errors' => false,
            'verify' => true,
            'headers' => [
                'Accept' => 'application/json, text/plain, */*',
                'User-Agent' => 'API-Inspector/1.0',
                ...$requestData->headers,
            ],
        ]);

        try {
            $start = microtime(true);

            $options = [];

            if (
                in_array($requestData->method, ['POST', 'PUT', 'PATCH', 'DELETE'], true)
                && $requestData->body !== null
            ) {
                if (is_array($requestData->body)) {
                    $options['json'] = $requestData->body;
                } else {
                    $options['body'] = $requestData->body;
                }
            }

            $response = $client->request(
                method: $requestData->method,
                uri: $normalizedUrl,
                options: $options,
            );

            $end = microtime(true);

            $responseTimeMs = round(($end - $start) * 1000, 2);

            $rawBody = (string) $response->getBody();
            $decodedBody = $this->jsonInspector->decode($rawBody);
            $headers = $this->normalizeHeaders($response->getHeaders());
            $isJson = $this->jsonInspector->isJson($rawBody);
            $hasPagination = $this->jsonInspector->hasPagination($headers, $decodedBody);
            $payloadSizeBytes = strlen($rawBody);

            $scores = $this->responseScorer->score(
                status: $response->getStatusCode(),
                responseTimeMs: $responseTimeMs,
                isJson: $isJson,
                hasPagination: $hasPagination,
                headers: $headers,
            );

            $insights = $this->buildInsights(
                status: $response->getStatusCode(),
                responseTimeMs: $responseTimeMs,
                isJson: $isJson,
                hasPagination: $hasPagination,
                headers: $headers,
                payloadSizeBytes: $payloadSizeBytes,
            );

            return new ApiAnalysisResult(
                url: $normalizedUrl,
                status: $response->getStatusCode(),
                responseTimeMs: $responseTimeMs,
                headers: $headers,
                body: $decodedBody,
                isJson: $isJson,
                hasPagination: $hasPagination,
                payloadSizeBytes: $payloadSizeBytes,
                insights: $insights,
                scores: $scores,
                finalScore: $scores['final'],
            );
        } catch (GuzzleException|\Throwable $e) {
            return new ApiAnalysisResult(
                url: $normalizedUrl,
                status: 0,
                responseTimeMs: 0,
                headers: [],
                body: null,
                isJson: false,
                hasPagination: false,
                payloadSizeBytes: 0,
                insights: [],
                scores: [
                    'performance' => 0,
                    'structure' => 0,
                    'quality' => 0,
                    'final' => 0,
                ],
                finalScore: 0,
                error: $e->getMessage(),
            );
        }
    }

    private function normalizeHeaders(array $headers): array
    {
        $normalized = [];

        foreach ($headers as $key => $values) {
            $normalized[$key] = implode(', ', $values);
        }

        return $normalized;
    }

    private function buildInsights(
        int $status,
        float $responseTimeMs,
        bool $isJson,
        bool $hasPagination,
        array $headers,
        int $payloadSizeBytes,
    ): array {
        $insights = [];

        if ($status >= 200 && $status < 300) {
            $insights[] = [
                'type' => 'success',
                'message' => 'A API respondeu com sucesso.',
            ];
        } else {
            $insights[] = [
                'type' => 'warning',
                'message' => 'A API retornou um status fora da faixa 2xx.',
            ];
        }

        if ($responseTimeMs > 500) {
            $insights[] = [
                'type' => 'warning',
                'message' => 'Tempo de resposta acima do ideal para uma API rápida.',
            ];
        } else {
            $insights[] = [
                'type' => 'success',
                'message' => 'Tempo de resposta saudável para consumo frontend/backend.',
            ];
        }

        if ($isJson) {
            $insights[] = [
                'type' => 'success',
                'message' => 'Resposta JSON válida detectada.',
            ];
        } else {
            $insights[] = [
                'type' => 'warning',
                'message' => 'A resposta não parece ser um JSON válido.',
            ];
        }

        if (! $hasPagination) {
            $insights[] = [
                'type' => 'warning',
                'message' => 'Nenhum indício de paginação encontrado na resposta.',
            ];
        } else {
            $insights[] = [
                'type' => 'success',
                'message' => 'Foram encontrados sinais de paginação.',
            ];
        }

        $headerKeys = array_map('strtolower', array_keys($headers));

        if (! in_array('cache-control', $headerKeys, true)) {
            $insights[] = [
                'type' => 'warning',
                'message' => 'Header Cache-Control não encontrado.',
            ];
        }

        if ($payloadSizeBytes > 500_000) {
            $insights[] = [
                'type' => 'warning',
                'message' => 'Payload grande. Vale revisar paginação ou compactação.',
            ];
        }

        return $insights;
    }
}