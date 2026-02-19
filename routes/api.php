<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\RatingController;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    // Settings
    Route::get('/settings/yandex-link', [SettingController::class, 'getYandexLink']);
    Route::post('/settings/yandex-link', [SettingController::class, 'saveYandexLink']);

    // Reviews and Rating
    Route::get('/reviews', [ReviewController::class, 'index']);
    Route::get('/rating', [RatingController::class, 'index']);
});
