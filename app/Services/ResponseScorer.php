<?php

namespace App\Services;

class ResponseScorer
{
    public function score(
        int $status,
        float $responseTimeMs,
        bool $isJson,
        bool $hasPagination,
        array $headers
    ): array {
        $performance = $this->scorePerformance($responseTimeMs);
        $structure = $this->scoreStructure($isJson, $hasPagination);
        $quality = $this->scoreQuality($status, $headers);

        $finalScore = (int) round(($performance + $structure + $quality) / 3);

        return [
            'performance' => $performance,
            'structure' => $structure,
            'quality' => $quality,
            'final' => $finalScore,
        ];
    }

    private function scorePerformance(float $responseTimeMs): int
    {
        return match (true) {
            $responseTimeMs <= 150 => 95,
            $responseTimeMs <= 300 => 85,
            $responseTimeMs <= 600 => 70,
            $responseTimeMs <= 1000 => 55,
            default => 35,
        };
    }

    private function scoreStructure(bool $isJson, bool $hasPagination): int
    {
        $score = 40;

        if ($isJson) {
            $score += 35;
        }

        if ($hasPagination) {
            $score += 25;
        }

        return min($score, 100);
    }

    private function scoreQuality(int $status, array $headers): int
    {
        $score = 50;

        if ($status >= 200 && $status < 300) {
            $score += 25;
        }

        $headerKeys = array_map('strtolower', array_keys($headers));

        if (in_array('content-type', $headerKeys, true)) {
            $score += 10;
        }

        if (in_array('cache-control', $headerKeys, true)) {
            $score += 10;
        }

        if (in_array('server', $headerKeys, true)) {
            $score += 5;
        }

        return min($score, 100);
    }
}