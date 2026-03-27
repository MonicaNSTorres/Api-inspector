<?php

namespace App\Data;

class ApiRequestData
{
    public function __construct(
        public readonly string $url,
        public readonly string $method,
        public readonly array $headers,
        public readonly array|string|null $body,
        public readonly ?string $rawBody = null,
    ) {}
}