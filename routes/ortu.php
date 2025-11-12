<?php
use App\Http\Controllers\ortu\DashboardController;
use App\Http\Controllers\ortu\KalenderAcaraController;
use App\Http\Controllers\ortu\NotificationController;
use App\Http\Controllers\ortu\PendaftaranController;
use App\Http\Controllers\ortu\ProfileController;
use App\Http\Controllers\ortu\TestimoniController;
use Illuminate\Support\Facades\Route;




/*
|--------------------------------------------------------------------------
| Orang Tua Routes
|--------------------------------------------------------------------------
| Prefix: /ortu
| Middleware: web, auth, role:ortu, check.profile.complete
| Name: ortu.*
*/

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::post('/notifications/mark-as-read', [NotificationController::class, 'markAsRead'])->name('notifications.mark-as-read');
Route::get('/status/mark-and-redirect', [NotificationController::class, 'markAsReadAndRedirect'])->name('status.mark-and-redirect');


// Formulir Pendaftaran
Route::get('/formulir', [PendaftaranController::class, 'index'])->name('formulir.index');
Route::get('/formulir/create', [PendaftaranController::class, 'create'])->name('formulir.create');
Route::post('/formulir/submit', [PendaftaranController::class, 'store'])->name('formulir.store');
Route::get('/formulir/show/{id}', [PendaftaranController::class, 'show'])->name('formulir.show');
//Edit 
Route::get('/formulir/{id}/edit', [PendaftaranController::class, 'edit'])->name('formulir.edit');
Route::put('/formulir/{id}', [PendaftaranController::class, 'update'])->name('formulir.update');
// Delete
Route::delete('/formulir/{id}', [PendaftaranController::class, 'destroy'])->name('formulir.destroy');

// View & Download Dokumen Pendaftaran (PRIVATE)
Route::get('/formulir/{id}/dokumen/{jenis}/view', [PendaftaranController::class, 'viewDokumen'])
    ->name('formulir.dokumen.view');
Route::get('/formulir/{id}/dokumen/{jenis}/download', [PendaftaranController::class, 'downloadDokumen'])
    ->name('formulir.dokumen.download');

// Status Pendaftaran
Route::get('/status', [PendaftaranController::class, 'status'])->name('status');

// Download Surat Penerimaan (untuk siswa yang diterima)
Route::get('/formulir/{id}/download-surat', [PendaftaranController::class, 'downloadSuratPenerimaan'])
    ->name('formulir.download-surat');

// Preview/View Surat Penerimaan di Browser
Route::get('/formulir/{id}/view-surat', [PendaftaranController::class, 'viewSuratPenerimaan'])
    ->name('formulir.view-surat');

// Profile (tanpa middleware check.profile.complete agar bisa akses saat incomplete)
Route::get('/profile/{id}', [ProfileController::class, 'edit'])->name('profile.edit')->withoutMiddleware('check.profile.complete');
Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update')->withoutMiddleware('check.profile.complete');
Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password')->withoutMiddleware('check.profile.complete');
Route::get('/profile/check-completion', [ProfileController::class, 'checkCompletion'])
    ->name('profile.check-completion')
    ->withoutMiddleware('check.profile.complete');

// Notifikasi
Route::get('/notifikasi', [DashboardController::class, 'notifikasi'])->name('notifikasi');

// Testimoni
Route::get('/testimoni/create', [TestimoniController::class, 'create'])->name('testimoni.create');
Route::post('/testimoni', [TestimoniController::class, 'store'])->name('testimoni.store');

// Bantuan
Route::get('/bantuan', [DashboardController::class, 'bantuan'])->name('bantuan');


Route::prefix('kalender-acara')->name('kalender-acara.')->group(function () {
    Route::get('/', [KalenderAcaraController::class, 'index'])->name('index');
    Route::get('/events', [KalenderAcaraController::class, 'getEvents'])->name('events');

    Route::get('/{kalender_acara}', [KalenderAcaraController::class, 'show'])->name('show');
});
