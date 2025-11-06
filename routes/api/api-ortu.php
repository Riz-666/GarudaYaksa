<?php

use App\Http\Controllers\Api\Ortu\DashboardController;
use App\Http\Controllers\Api\Ortu\KalenderAcaraController;
use App\Http\Controllers\Api\Ortu\PendaftaranController;
use App\Http\Controllers\Api\Ortu\ProfileController;
use App\Http\Controllers\Api\Ortu\TestimoniController;
use Illuminate\Support\Facades\Route;



/*
|--------------------------------------------------------------------------
| API Routes - Ortu (Orang Tua)
|--------------------------------------------------------------------------
| Base URL: /api/ortu
| Middleware: api (dari bootstrap/app.php)
| Auth: auth:sanctum + api_role:ortu
*/

// ✅ Middleware api_role:ortu
Route::middleware(['api_role:ortu'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/dashboard/statistics', [DashboardController::class, 'getStatistics']);
    Route::get('/dashboard/recent-activities', [DashboardController::class, 'getRecentActivities']);
    
    // Pendaftaran
    Route::prefix('pendaftaran')->group(function () {
        Route::get('/', [PendaftaranController::class, 'index']); // List pendaftaran milik ortu
        Route::post('/', [PendaftaranController::class, 'store']); // Daftar baru
        Route::get('/{id}', [PendaftaranController::class, 'show']); // Detail
        Route::put('/{id}', [PendaftaranController::class, 'update']); // Edit (jika masih status diajukan)
        Route::delete('/{id}', [PendaftaranController::class, 'destroy']); // Batalkan pendaftaran

        // Dokumen
        Route::post('/{id}/dokumen', [PendaftaranController::class, 'uploadDokumen']);
        Route::get('/{id}/dokumen/{jenis}', [PendaftaranController::class, 'getDokumen']);


        Route::get('/{id}/view-surat-penerimaan', [PendaftaranController::class, 'viewSuratPenerimaan']);
        Route::get('/{id}/download-surat-penerimaan', [PendaftaranController::class, 'downloadSuratPenerimaan']);
    });

    Route::prefix('kalender-acara')->group(function () {
        Route::get('/', [KalenderAcaraController::class, 'index']);
        Route::get('/{id}', [KalenderAcaraController::class, 'show']);
        Route::get('/events', [KalenderAcaraController::class, 'getEvents']); // Endpoint baru untuk kalender
    });

    // group untuk testimoni
    Route::prefix('testimoni')->group(function () {
        Route::get('/form-options', [TestimoniController::class, 'getFormOptions']);
        Route::post('/', [TestimoniController::class, 'store']);
    });
});
