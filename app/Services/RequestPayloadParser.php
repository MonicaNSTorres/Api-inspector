<?php

namespace App\Services;

use App\Data\ApiRequestData;

class RequestPayloadParser
{
    public function parse(
        string $url,
        string $method,
        ?string $headers,
        ?string $body
    ): ApiRequestData {
        $parsedHeaders = $this->parseHeaders($headers);
        $trimmedBody = trim((string) $body);

        $parsedBody = null;

        if ($trimmedBody !== '') {
            json_decode($trimmedBody, true);

            if (json_last_error() === JSON_ERROR_NONE) {
                $parsedBody = json_decode($trimmedBody, true);
            } else {
                $parsedBody = $trimmedBody;
            }
        }

        return new ApiRequestData(
            url: trim($url),
            method: strtoupper(trim($method)),
            headers: $parsedHeaders,
            body: $parsedBody,
            rawBody: $trimmedBody !== '' ? $trimmedBody : null,
        );
    }

    private function parseHeaders(?string $headers): array
    {
        $result = [];

        $content = trim((string) $headers);

        if ($content === '') {
            return $result;
        }

        $lines = preg_split('/\r\n|\r|\n/', $content);

        foreach ($lines as $line) {
            $line = trim($line);

            if ($line === '' || ! str_contains($line, ':')) {
                continue;
            }

            [$key, $value] = explode(':', $line, 2);

            $key = trim($key);
            $value = trim($value);

            if ($key !== '') {
                $result[$key] = $value;
            }
        }

        return $result;
    }
}