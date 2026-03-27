<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApiAnalysis extends Model
{
    protected $fillable = [
        'url',
        'method',
        'request_headers',
        'request_body',
        'status',
        'response_time_ms',
        'payload_size_bytes',
        'is_json',
        'has_pagination',
        'score_performance',
        'score_structure',
        'score_quality',
        'final_score',
        'response_headers',
        'response_body_preview',
        'insights',
        'error_message',
    ];

    protected $casts = [
        'is_json' => 'boolean',
        'has_pagination' => 'boolean',
        'response_headers' => 'array',
        'insights' => 'array',
        'response_time_ms' => 'decimal:2',
    ];
}