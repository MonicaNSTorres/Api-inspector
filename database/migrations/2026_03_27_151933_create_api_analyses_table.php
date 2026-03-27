<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('api_analyses', function (Blueprint $table) {
            $table->id();
            $table->string('url', 2048);
            $table->string('method', 10);
            $table->longText('request_headers')->nullable();
            $table->longText('request_body')->nullable();

            $table->unsignedSmallInteger('status')->default(0);
            $table->decimal('response_time_ms', 10, 2)->default(0);
            $table->unsignedInteger('payload_size_bytes')->default(0);

            $table->boolean('is_json')->default(false);
            $table->boolean('has_pagination')->default(false);

            $table->unsignedTinyInteger('score_performance')->default(0);
            $table->unsignedTinyInteger('score_structure')->default(0);
            $table->unsignedTinyInteger('score_quality')->default(0);
            $table->unsignedTinyInteger('final_score')->default(0);

            $table->json('response_headers')->nullable();
            $table->longText('response_body_preview')->nullable();
            $table->json('insights')->nullable();
            $table->text('error_message')->nullable();

            $table->timestamps();

            $table->index(['method', 'created_at']);
            $table->index(['status', 'created_at']);
            $table->index(['final_score', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('api_analyses');
    }
};