<?php

namespace App\Services;

use App\Data\ApiAnalysisResult;
use App\Data\ApiRequestData;
use App\Models\ApiAnalysis;
use Illuminate\Database\Eloquent\Collection;

class ApiAnalysisHistoryService
{
    public function store(ApiRequestData $requestData, ApiAnalysisResult $result): ApiAnalysis
    {
        return ApiAnalysis::create([
            'url' => $requestData->url,
            'method' => $requestData->method,
            'request_headers' => !empty($requestData->headers)
                ? json_encode($requestData->headers, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
                : null,
            'request_body' => $requestData->rawBody,
            'status' => $result->status,
            'response_time_ms' => $result->responseTimeMs,
            'payload_size_bytes' => $result->payloadSizeBytes,
            'is_json' => $result->isJson,
            'has_pagination' => $result->hasPagination,
            'score_performance' => $result->scores['performance'] ?? 0,
            'score_structure' => $result->scores['structure'] ?? 0,
            'score_quality' => $result->scores['quality'] ?? 0,
            'final_score' => $result->finalScore,
            'response_headers' => $result->headers,
            'response_body_preview' => $this->buildBodyPreview($result->body),
            'insights' => $result->insights,
            'error_message' => $result->error,
        ]);
    }

    public function recent(int $limit = 8): Collection
    {
        return ApiAnalysis::query()
            ->latest()
            ->limit($limit)
            ->get();
    }

    public function findById(int $id): ?ApiAnalysis
    {
        return ApiAnalysis::find($id);
    }

    private function buildBodyPreview(array|string|null $body): ?string
    {
        if ($body === null) {
            return null;
        }

        $content = is_array($body)
            ? json_encode($body, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
            : (string) $body;

        if ($content === false) {
            return null;
        }

        return mb_substr($content, 0, 8000);
    }
}