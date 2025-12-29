<?php

use App\Http\Controllers\Api\KnowledgeApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware('bearer')->group(function () {
    Route::get('/knowledge', [KnowledgeApiController::class, 'index']);
    Route::post('/knowledge', [KnowledgeApiController::class, 'store']);
});
