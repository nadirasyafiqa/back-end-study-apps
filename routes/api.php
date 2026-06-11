<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MindMapController;
use App\Http\Controllers\Api\PomodoroSessionController;
use App\Http\Controllers\Api\PomodoroSettingController;
use App\Http\Controllers\Api\ProgressController;
use App\Http\Controllers\Api\TodoController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->middleware('throttle:api-auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
    });
});

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('todos', TodoController::class);
    Route::patch('todos/{todo}/toggle', [TodoController::class, 'toggle']);

    Route::get('pomodoro/settings', [PomodoroSettingController::class, 'show']);
    Route::put('pomodoro/settings', [PomodoroSettingController::class, 'update']);

    Route::get('pomodoro/sessions', [PomodoroSessionController::class, 'index']);
    Route::post('pomodoro/sessions', [PomodoroSessionController::class, 'store']);
    Route::get('pomodoro/sessions/{session}', [PomodoroSessionController::class, 'show']);
    Route::post('pomodoro/sessions/{session}/complete', [PomodoroSessionController::class, 'complete']);
    Route::post('pomodoro/sessions/{session}/cancel', [PomodoroSessionController::class, 'cancel']);



    Route::patch('mind-maps/{mind_map}/favorite', [MindMapController::class, 'toggleFavorite']);
    Route::apiResource('mind-maps', MindMapController::class);

    Route::get('progress/streak', [ProgressController::class, 'streak']);
    Route::get('progress/daily-stats', [ProgressController::class, 'dailyStats']);
    Route::get('progress/summary', [ProgressController::class, 'summary']);
});
