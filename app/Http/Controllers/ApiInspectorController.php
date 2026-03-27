<?php

namespace App\Http\Controllers;

use App\Http\Requests\AnalyzeApiRequest;
use App\Services\ApiAnalysisHistoryService;
use App\Services\ApiInspectorService;
use App\Services\RequestPayloadParser;
use Illuminate\Contracts\View\View;

class ApiInspectorController extends Controller
{
    public function __construct(
        private readonly ApiInspectorService $apiInspectorService,
        private readonly RequestPayloadParser $requestPayloadParser,
        private readonly ApiAnalysisHistoryService $historyService,
    ) {}

    public function index(): View
    {
        return view('api-inspector.index', [
            'formData' => $this->defaultFormData(),
            'recentAnalyses' => $this->historyService->recent(),
            'exampleApis' => $this->exampleApis(),
        ]);
    }

    public function analyze(AnalyzeApiRequest $request): View
    {
        $validated = $request->validated();

        $requestData = $this->requestPayloadParser->parse(
            url: $validated['url'],
            method: $validated['method'],
            headers: $validated['headers'] ?? null,
            body: $validated['body'] ?? null,
        );

        $result = $this->apiInspectorService->analyze($requestData);

        $this->historyService->store($requestData, $result);

        return view('api-inspector.index', [
            'result' => $result,
            'formData' => [
                'url' => $validated['url'],
                'method' => $validated['method'],
                'headers' => $validated['headers'] ?? '',
                'body' => $validated['body'] ?? '',
            ],
            'recentAnalyses' => $this->historyService->recent(),
            'exampleApis' => $this->exampleApis(),
        ]);
    }

    public function replay(int $id): View
    {
        $analysis = $this->historyService->findById($id);

        $formData = $this->defaultFormData();

        if ($analysis) {
            $headers = '';

            if (!empty($analysis->request_headers)) {
                $decodedHeaders = json_decode($analysis->request_headers, true);

                if (is_array($decodedHeaders)) {
                    $lines = [];

                    foreach ($decodedHeaders as $key => $value) {
                        $lines[] = $key . ': ' . $value;
                    }

                    $headers = implode("\n", $lines);
                }
            }

            $formData = [
                'url' => $analysis->url,
                'method' => $analysis->method,
                'headers' => $headers,
                'body' => $analysis->request_body ?? '',
            ];
        }

        return view('api-inspector.index', [
            'formData' => $formData,
            'recentAnalyses' => $this->historyService->recent(),
            'exampleApis' => $this->exampleApis(),
        ]);
    }

    private function defaultFormData(): array
    {
        return [
            'url' => 'https://jsonplaceholder.typicode.com/posts',
            'method' => 'GET',
            'headers' => '',
            'body' => '',
        ];
    }

    private function exampleApis(): array
    {
        return [
            [
                'name' => 'GitHub User',
                'method' => 'GET',
                'url' => 'https://api.github.com/users/octocat',
                'description' => 'Boa para testar headers, rate limit e estrutura JSON.',
                'body' => '',
                'headers' => [],
            ],
            [
                'name' => 'JSONPlaceholder Posts',
                'method' => 'GET',
                'url' => 'https://jsonplaceholder.typicode.com/posts',
                'description' => 'Ótima para payloads maiores e testes rápidos.',
                'body' => '',
                'headers' => [],
            ],
            [
                'name' => 'JSONPlaceholder Create',
                'method' => 'POST',
                'url' => 'https://jsonplaceholder.typicode.com/posts',
                'description' => 'Perfeita para testar envio de JSON no body.',
                'body' => [
                    'title' => 'API Inspector',
                    'body' => 'Projeto em Laravel para análise de APIs',
                    'userId' => 1,
                ],
                'headers' => [],
            ],
            [
                'name' => 'ReqRes Users',
                'method' => 'GET',
                'url' => 'https://reqres.in/api/users?page=2',
                'description' => 'Boa para validar paginação e estrutura de resposta.',
                'body' => '',
                'headers' => [],
            ],
            [
                'name' => 'JSONPlaceholder Update',
                'method' => 'PUT',
                'url' => 'https://jsonplaceholder.typicode.com/posts/1',
                'description' => 'Boa para testar atualização com payload JSON.',
                'body' => [
                    'id' => 1,
                    'title' => 'Atualizado pelo API Inspector',
                    'body' => 'Payload editado visualmente',
                    'userId' => 1,
                ],
                'headers' => [],
            ],
        ];
    }
}