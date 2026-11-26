<?php

use App\Http\Controllers\Api\StudentApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/students', [StudentApiController::class, 'index'])->middleware('throttle:api');
Route::get('/students/{student}', [StudentApiController::class, 'show'])->middleware('throttle:api');

Route::middleware(['auth:sanctum', 'admin', 'throttle:api'])->group(function () {
    Route::post('/students', [StudentApiController::class, 'store']);
    Route::put('/students/{student}', [StudentApiController::class, 'update']);
    Route::patch('/students/{student}', [StudentApiController::class, 'update']);
    Route::delete('/students/{student}', [StudentApiController::class, 'destroy']);
});

