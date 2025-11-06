<?php

use App\Http\Controllers\Api\Kepsek\DashboardController;
use App\Http\Controllers\Api\Kepsek\GalleryController;
use App\Http\Controllers\Api\Kepsek\KalenderAcaraController;
use App\Http\Controllers\Api\Kepsek\PendaftaranController;
use App\Http\Controllers\Api\Kepsek\PenggunaController;
use App\Http\Controllers\Api\Kepsek\TestimoniController;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| API Routes - Kepsek
|--------------------------------------------------------------------------
| Base URL: /api/kepsek
| Middleware: api (dari bootstrap/app.php)
| Auth: auth:sanctum + api_role:kepsek
*/

// ✅ Middleware auth:sanctum + api_role:kepsek
Route::middleware(['api_role:kepsek'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/dashboard/statistics', [DashboardController::class, 'getStatistics']);

    // Pendaftaran
    Route::prefix('pendaftaran')->group(function () {
        Route::get('/', [PendaftaranController::class, 'index']);
        Route::get('/statistics', [PendaftaranController::class, 'getStatistics']);
        Route::get('/{id}', [PendaftaranController::class, 'show']);
        Route::get('/{id}/status', [PendaftaranController::class, 'getStatus']);
        Route::post('/{id}/update-status', [PendaftaranController::class, 'updateStatus']);
        Route::delete('/{id}', [PendaftaranController::class, 'destroy']);

        // Dokumen  
        Route::get('/{id}/dokumen', [PendaftaranController::class, 'getDokumenList']);
        Route::get('/{id}/dokumen/{jenis}', [PendaftaranController::class, 'getDokumen']);

        // ✅ Tambahkan ini di akhir grup pendaftaran
        Route::get('/{id}/download-pdf', [PendaftaranController::class, 'downloadPDF']);
        Route::get('/{id}/view-dokumen', [PendaftaranController::class, 'viewDokumenData']);
    });

    // Pengguna
    Route::get('/pengguna', [PenggunaController::class, 'index']);
    Route::post('/pengguna', [PenggunaController::class, 'store']);
    Route::get('/pengguna/{id}', [PenggunaController::class, 'show']);
    Route::put('/pengguna/{id}', [PenggunaController::class, 'update']);
    Route::delete('/pengguna/{id}', [PenggunaController::class, 'destroy']);

    // Gallery
    Route::get('/gallery', [GalleryController::class, 'index']);
    Route::post('/gallery', [GalleryController::class, 'store']);
    Route::get('/gallery/{id}', [GalleryController::class, 'show']);
    Route::post('/gallery/{id}', [GalleryController::class, 'update']);
    Route::delete('/gallery/{id}', [GalleryController::class, 'destroy']);

    // Testimoni
    Route::get('/testimoni', [TestimoniController::class, 'index']);
    Route::get('/testimoni/{id}', [TestimoniController::class, 'show']);
    Route::post('/testimoni/{id}/approve', [TestimoniController::class, 'approve']);
    Route::post('/testimoni/{id}/toggle-featured', [TestimoniController::class, 'toggleFeatured']);
    Route::delete('/testimoni/{id}', [TestimoniController::class, 'destroy']);

    //Kalender Acara
    Route::prefix('kalender-acara')->group(function () {
        Route::get('/', [KalenderAcaraController::class, 'index']);
        Route::post('/', [KalenderAcaraController::class, 'store']);
        Route::get('/{id}', [KalenderAcaraController::class, 'show']);      // ✅
        Route::put('/{id}', [KalenderAcaraController::class, 'update']);    // ✅
        Route::delete('/{id}', [KalenderAcaraController::class, 'destroy']); // ✅

        Route::get('/events', [KalenderAcaraController::class, 'getEvents']);
    });
});
