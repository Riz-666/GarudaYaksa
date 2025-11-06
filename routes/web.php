<?php

use App\Http\Controllers\AplikasiController;
use App\Http\Controllers\BiayaPendidikanController;
use App\Http\Controllers\FormulirPendaftaranController;
use App\Http\Controllers\GalleryFotoController;
use App\Http\Controllers\GalleryVideoController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProgramEkskulController;
use App\Http\Controllers\ProgramKbTkController;
use App\Http\Controllers\ProgramKurikulumController;
use Illuminate\Support\Facades\Route;







Route::get('/', [IndexController::class, 'index'])->name('index');


// Guest only routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login/submit', [LoginController::class, 'login'])->name('submit.login');

    Route::get('/register', [LoginController::class, 'showRegisterForm'])->name('register');
    Route::post('/register/submit', [LoginController::class, 'register'])->name('register.store');

    Route::get('/auth/google', [LoginController::class, 'redirectToGoogle'])->name('auth.google');
    Route::get('/auth/google/callback', [LoginController::class, 'handleGoogleCallback']);
});

// Auth only routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});



// Aplikasi Routes - Authenticated users only
Route::middleware(['auth'])->prefix('aplikasi')->name('aplikasi.')->group(function () {

    // Check if aplikasi exists (untuk semua user)
    Route::get('/check', [AplikasiController::class, 'checkAplikasi'])->name('check');

    // Get aplikasi info (untuk semua user)
    Route::get('/info', [AplikasiController::class, 'info'])->name('info');

    // Download aplikasi (untuk semua user yang sudah login)
    Route::get('/download', [AplikasiController::class, 'download'])->name('download');

    // Upload & Delete (Kepsek only)
    Route::middleware(['role:kepsek'])->group(function () {
        Route::post('/upload', [AplikasiController::class, 'upload'])->name('upload');
        Route::delete('/delete', [AplikasiController::class, 'delete'])->name('delete');
    });
});


Route::middleware(['auth'])->group(function () {

    // Notification Routes
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [NotificationController::class, 'index'])->name('index');
        Route::get('/all', [NotificationController::class, 'all'])->name('all');
        Route::post('/{id}/mark-as-read', [NotificationController::class, 'markAsRead'])->name('markAsRead');
        Route::post('/mark-all-as-read', [NotificationController::class, 'markAllAsRead'])->name('markAllAsRead');
        Route::delete('/{id}', [NotificationController::class, 'destroy'])->name('destroy');
        Route::get('/unread-count', [NotificationController::class, 'unreadCount'])->name('unreadCount');
    });
});



// Gallery
// Gallery foto - Tampilan utama gallery
Route::get('/gallery/foto', [GalleryFotoController::class, 'index'])->name('gallery.foto.index');

// Gallery Detail foto - Lihat detail satu gallery item
Route::get('/gallery/foto/{id}', [GalleryFotoController::class, 'show'])->name('gallery.foto.show');

// Gallery foto AJAX Routes - Untuk filter dan search
Route::get('/gallery/foto/category/{kategori}', [GalleryFotoController::class, 'getByCategory'])->name('gallery.foto.category');
Route::get('/gallery/foto/search', [GalleryFotoController::class, 'search'])->name('gallery.foto.search');

// Gallery foto Statistics (Optional - bisa digunakan untuk admin dashboard)
Route::get('/gallery/foto/stats', [GalleryFotoController::class, 'statistics'])->name('gallery.foto.stats');

//VIDEO
// Gallery video Index - Tampilan utama gallery
Route::get('/gallery/video', [GalleryVideoController::class, 'index'])->name('gallery.video.index');

// Gallery Detail video- Lihat detail satu gallery item
Route::get('/gallery/video/{id}', [GalleryVideoController::class, 'show'])->name('gallery.video.show');

// Gallery video AJAX Routes - Untuk filter dan search
Route::get('/gallery/video/category/{kategori}', [GalleryVideoController::class, 'getByCategory'])->name('gallery.video.category');
Route::get('/gallery/video/search', [GalleryVideoController::class, 'search'])->name('gallery.video.search');

// Gallery video Statistics (Optional - bisa digunakan untuk admin dashboard)
Route::get('/gallery/video/stats', [GalleryVideoController::class, 'statistics'])->name('gallery.video.stats');



// Route untuk halaman KB & TK
Route::get('/program/unggulan/kbtk', [ProgramKbTkController::class, 'indexKBTK'])->name('program.kbtk');

// Route untuk detail program (jika butuh halaman terpisah atau modal AJAX)
Route::get('/program/{id}', [ProgramKbTkController::class, 'show'])->name('program.show');

// API Routes untuk AJAX requests
Route::prefix('api/program')->group(function () {
    // Get programs by type (KB/TK)
    Route::get('/type', [ProgramKbTkController::class, 'getByType'])->name('program.getByType');

    // Search KB & TK programs
    Route::get('/search-kbtk', [ProgramKbTkController::class, 'searchKBTK'])->name('program.searchKBTK');
});



// Route untuk halaman Kurikulum
Route::get('/program/unggulan/kurikulum', [ProgramKurikulumController::class, 'indexKurikulum'])->name('program.kurikulum');

// API Routes untuk AJAX requests
Route::prefix('api/program')->group(function () {

    // Search KB & TK programs
    Route::get('/search-kurikulum', [ProgramKurikulumController::class, 'searchKurikulum'])->name('program.searchKurikulum');

});


// Route untuk halaman Kurikulum
Route::get('/program/unggulan/Ekstrakulikuler', [ProgramEkskulController::class, 'indexEkskul'])->name('program.ekskul');

// API Routes untuk AJAX requests
Route::prefix('api/program')->group(function () {

    // Search KB & TK programs
    Route::get('/search-Ekstrakulikuler', [ProgramEkskulController::class, 'searchEkskul'])->name('program.searchEkskul');

});


// Profile
Route::get('/profile', [ProfileController::class, 'index'])->name('profile');


// Route untuk halaman biaya pendidikan utama
Route::get('/biaya-pendidikan', [BiayaPendidikanController::class, 'index'])->name('biaya.index');

// Route untuk halaman perbandingan biaya
Route::get('/biaya-pendidikan/compare', [BiayaPendidikanController::class, 'compare'])->name('biaya.compare');

// API Routes untuk AJAX requests
Route::prefix('api/biaya')->group(function () {
    // Get biaya by program
    Route::get('/program', [BiayaPendidikanController::class, 'getByProgram'])->name('biaya.getByProgram');

    // Get summary of all programs
    Route::get('/summary', [BiayaPendidikanController::class, 'summary'])->name('biaya.summary');

    // Calculate payment plan (installment)
    Route::post('/calculate', [BiayaPendidikanController::class, 'calculatePayment'])->name('biaya.calculate');

    // Get statistics (for admin)
    Route::get('/statistics', [BiayaPendidikanController::class, 'statistics'])->name('biaya.statistics');
});


Route::get('/formulir-pendaftaran', [FormulirPendaftaranController::class, 'index'])->name('formulir.pendaftaran');

// Alternative routes (jika mau pakai URL berbeda)
Route::get('/pendaftaran', [FormulirPendaftaranController::class, 'index'])->name('pendaftaran.info');

Route::get('/daftar', [FormulirPendaftaranController::class, 'index'])->name('daftar.info');
