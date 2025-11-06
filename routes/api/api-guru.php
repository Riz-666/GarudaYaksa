<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Guru\DashboardController;
use App\Http\Controllers\Api\Guru\GalleryController;
use App\Http\Controllers\Api\Guru\KalenderAcaraController; 

Route::middleware('api_role:guru')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // Gallery routes
    Route::get('/gallery', [GalleryController::class, 'index']);
    Route::post('/gallery', [GalleryController::class, 'store']);
    Route::get('/gallery/{id}', [GalleryController::class, 'show']);
    Route::put('/gallery/{id}', [GalleryController::class, 'update']);
    Route::post('/gallery/{id}', [GalleryController::class, 'update']);
    Route::delete('/gallery/{id}', [GalleryController::class, 'destroy']);

    // TAMBAH: Kalender Acara routes
    Route::get('/kalender-acara', [KalenderAcaraController::class, 'index']);
    Route::post('/kalender-acara', [KalenderAcaraController::class, 'store']);
    Route::get('/kalender-acara/events', [KalenderAcaraController::class, 'getEvents']);
    Route::get('/kalender-acara/{id}', [KalenderAcaraController::class, 'show']);
    Route::put('/kalender-acara/{id}', [KalenderAcaraController::class, 'update']);
    Route::delete('/kalender-acara/{id}', [KalenderAcaraController::class, 'destroy']);
});
