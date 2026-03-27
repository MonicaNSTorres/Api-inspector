<?php

use App\Http\Controllers\ApiInspectorController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ApiInspectorController::class, 'index'])->name('api-inspector.index');
Route::post('/analyze', [ApiInspectorController::class, 'analyze'])->name('api-inspector.analyze');
Route::get('/replay/{id}', [ApiInspectorController::class, 'replay'])->name('api-inspector.replay');