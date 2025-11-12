<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\FcmController;
use App\Http\Controllers\Api\SiteSettingController;
use Illuminate\Support\Facades\Route;

// ========================================
// PUBLIC ROUTES (No Auth Required)
// ========================================

// Site Setting (public)
Route::get('/site-setting', [SiteSettingController::class, 'show']);

// ========================================
// AUTH ROUTES (Login & Register)
// ========================================

Route::prefix('auth')->group(function () {
    // Login dengan rate limiting
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1');

    // Google Login dengan rate limiting
    Route::post('/login/google', [AuthController::class, 'loginWithGoogle'])
        ->middleware('throttle:10,1');

    // ✅ FIX: Logout HANYA pakai auth:sanctum, TANPA simple.sanctum
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
    });
});

// ========================================
// FCM ROUTES (Protected)
// ========================================

// ✅ FCM tetap pakai simple.sanctum (ini udah bener)
Route::middleware('simple.sanctum')->group(function () {
    Route::post('/fcm/update-token', [FcmController::class, 'updateToken']);
    Route::post('/fcm/delete-token', [FcmController::class, 'deleteToken']);
});

// ========================================
// ROLE-BASED API ROUTES
// ========================================

// Kepsek routes
Route::middleware('api')->prefix('kepsek')->group(base_path('routes/api/api-kepsek.php'));

// Guru routes
Route::middleware('api')->prefix('guru')->group(base_path('routes/api/api-guru.php'));

// Ortu routes
Route::middleware('api')->prefix('ortu')->group(base_path('routes/api/api-ortu.php'));
