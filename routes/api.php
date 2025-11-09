<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TodoController;
use App\Http\Controllers\TodoExportController;
use App\Http\Controllers\TodoOverdueController;
use App\Http\Controllers\TodoStatsController;
use Illuminate\Support\Facades\Route;

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login'])->name('login');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);

    Route::prefix('todos')->group(function () {
        Route::get('stats', TodoStatsController::class);
        Route::get('overdue', TodoOverdueController::class);
        Route::get('export', TodoExportController::class);
        Route::put('{id}', [TodoController::class, 'completeUpdate']);
        Route::patch('{id}', [TodoController::class, 'update']);
    });

    Route::apiResource('todos', TodoController::class)->except([
        'create',
        'update',
        'edit',
    ]);
});
