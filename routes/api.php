<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\FcmController;
use App\Http\Controllers\Api\SiteSettingController;
use App\Models\User;
use Illuminate\Support\Facades\Route;





    //site setting
    Route::get('/site-setting', [SiteSettingController::class, 'show']);

Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/login/google', [AuthController::class, 'loginWithGoogle']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
    });
});

Route::middleware('simple.sanctum')->group(function () {
    Route::post('/fcm/update-token', [FcmController::class, 'updateToken']);
    Route::post('/fcm/delete-token', [FcmController::class, 'deleteToken']);
});

