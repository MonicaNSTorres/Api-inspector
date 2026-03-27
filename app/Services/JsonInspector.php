<?php

namespace App\Services;

class JsonInspector
{
    public function isJson(string $content): bool
    {
        json_decode($content, true);
        return json_last_error() === JSON_ERROR_NONE;
    }

    public function decode(string $content): array|string|null
    {
        if (! $this->isJson($content)) {
            return $content;
        }

        return json_decode($content, true);
    }

    public function hasPagination(array $headers, array|string|null $body): bool
    {
        $headerKeys = array_map('strtolower', array_keys($headers));

        $paginationHeaders = [
            'x-total-count',
            'x-page',
            'x-per-page',
            'link',
            'x-pagination-total-count',
        ];

        foreach ($paginationHeaders as $header) {
            if (in_array($header, $headerKeys, true)) {
                return true;
            }
        }

        if (is_array($body)) {
            $commonKeys = [
                'meta',
                'pagination',
                'links',
                'total',
                'per_page',
                'current_page',
                'last_page',
            ];

            foreach ($commonKeys as $key) {
                if (array_key_exists($key, $body)) {
                    return true;
                }
            }
        }

        return false;
    }
}