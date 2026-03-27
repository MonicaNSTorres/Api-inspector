<?php

namespace App\Data;

class ApiAnalysisResult
{
    public function __construct(
        public readonly string $url,
        public readonly int $status,
        public readonly float $responseTimeMs,
        public readonly array $headers,
        public readonly array|string|null $body,
        public readonly bool $isJson,
        public readonly bool $hasPagination,
        public readonly int $payloadSizeBytes,
        public readonly array $insights,
        public readonly array $scores,
        public readonly int $finalScore,
        public readonly ?string $error = null,
    ) {}
}