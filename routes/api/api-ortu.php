<?php

use App\Http\Controllers\Api\Ortu\DashboardController;
use App\Http\Controllers\Api\Ortu\KalenderAcaraController;
use App\Http\Controllers\Api\Ortu\PendaftaranController;
use App\Http\Controllers\Api\Ortu\ProfileController;
use App\Http\Controllers\Api\Ortu\TestimoniController;
use Illuminate\Support\Facades\Route;

Route::middleware(['api_role:ortu'])->group(function () {

    // ========================================
    // DASHBOARD (Read-only, throttle normal)
    // ========================================
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/dashboard/statistics', [DashboardController::class, 'getStatistics']);
    Route::get('/dashboard/recent-activities', [DashboardController::class, 'getRecentActivities']);

    // ========================================
    // PENDAFTARAN
    // ========================================

    // Read operations 
    Route::get('/pendaftaran', [PendaftaranController::class, 'index']);
    Route::get('/pendaftaran/kuota', [PendaftaranController::class, 'getQuota']);
    Route::get('/pendaftaran/{id}', [PendaftaranController::class, 'show']);

    Route::post('/pendaftaran', [PendaftaranController::class, 'store']);
    Route::put('/pendaftaran/{id}', [PendaftaranController::class, 'update']);
    Route::delete('/pendaftaran/{id}', [PendaftaranController::class, 'destroy']);
    Route::post('/pendaftaran/{id}/dokumen', [PendaftaranController::class, 'uploadDokumen']);

    // Dokumen operations (read)
    Route::get('/pendaftaran/{id}/dokumen/{jenis}', [PendaftaranController::class, 'getDokumen']);

    Route::get('/pendaftaran/{id}/view-surat-penerimaan', [PendaftaranController::class, 'viewSuratPenerimaan']);
    Route::get('/pendaftaran/{id}/download-surat-penerimaan', [PendaftaranController::class, 'downloadSuratPenerimaan']);

    // ========================================
    // KALENDER ACARA (Read-only)
    // ========================================
    Route::prefix('kalender-acara')->group(function () {
        Route::get('/', [KalenderAcaraController::class, 'index']);
        Route::get('/{id}', [KalenderAcaraController::class, 'show']);
        Route::get('/events', [KalenderAcaraController::class, 'getEvents']);
    });

    // ========================================
    // TESTIMONI
    // ========================================
    Route::prefix('testimoni')->group(function () {
        Route::get('/form-options', [TestimoniController::class, 'getFormOptions']);

        // ✅ Rate limit untuk submit testimoni (5 per hari)
        Route::middleware('throttle:5,1440')->group(function () {
            Route::post('/', [TestimoniController::class, 'store']);
        });
    });
});
