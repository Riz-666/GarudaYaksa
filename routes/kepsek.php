<?php

use App\Http\Controllers\Kepsek\BiayaPendidikanController;
use App\Http\Controllers\Kepsek\DashboardController;
use App\Http\Controllers\Kepsek\FasilitasController;
use App\Http\Controllers\Kepsek\GaleriController;
use App\Http\Controllers\Kepsek\GuruController;
use App\Http\Controllers\Kepsek\KalenderAcaraController;
use App\Http\Controllers\Kepsek\LaporanController;
use App\Http\Controllers\Kepsek\NotificationController;
use App\Http\Controllers\Kepsek\PendaftaranController;
use App\Http\Controllers\Kepsek\PenggunaController;
use App\Http\Controllers\Kepsek\ProfileController;
use App\Http\Controllers\Kepsek\ProgramUnggulanController;
use App\Http\Controllers\Kepsek\SampahController;
use App\Http\Controllers\Kepsek\SettingController;
use App\Http\Controllers\Kepsek\SiswaController;
use App\Http\Controllers\Kepsek\SiteSettingController;
use App\Http\Controllers\Kepsek\StaffController;
use App\Http\Controllers\Kepsek\TestimoniController;
use Illuminate\Support\Facades\Route;





/*
|--------------------------------------------------------------------------
| Kepala Sekolah Routes
|--------------------------------------------------------------------------
| Prefix: /kepsek
| Middleware: web, auth, role:kepsek
| Name: kepsek.*
*/

// Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
// Download Rekap Statistik PDF
    Route::get('/download-rekap', [DashboardController::class, 'downloadRekap'])->name('download-rekap');

// Notification routes
    Route::get('/notifications', [NotificationController::class, 'getNotifications'])->name('notifications.get');
    Route::post('/notifications/mark-as-read', [NotificationController::class, 'markAsRead'])->name('notifications.mark-as-read');

// Kelola Pengguna
Route::prefix('pengguna')->name('users.')->group(function () {
    Route::get('/', [PenggunaController::class, 'index'])->name('index');
    Route::post('/', [PenggunaController::class, 'store'])->name('store');
    Route::get('/{id}', [PenggunaController::class, 'show'])->name('show');
    Route::get('/{id}/edit', [PenggunaController::class, 'edit'])->name('edit');
    Route::put('/{id}', [PenggunaController::class, 'update'])->name('update');
    Route::delete('/{id}', [PenggunaController::class, 'destroy'])->name('destroy');
});

Route::prefix('profile')->name('profile.')->group(function () {
    // Profile
    Route::get('/{id}', [ProfileController::class, 'edit'])->name('edit');
    Route::put('/update', [ProfileController::class, 'update'])->name('update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('password');
});

// Pendaftaran Management -
Route::prefix('pendaftaran')->name('pendaftaran.')->group(function () {
    // Index - List pendaftaran
    Route::get('/', [PendaftaranController::class, 'index'])->name('index');

    // Routes dengan parameter - HARUS di bawah routes statis
    Route::get('detail/{id}', [PendaftaranController::class, 'show'])->name('show');
    Route::get('dokumen/{id}/{jenis}', [PendaftaranController::class, 'tampilkanDokumen'])->name('dokumen');
    Route::get('status/{id}', [PendaftaranController::class, 'getStatus'])->name('status');
    Route::post('update-status/{id}', [PendaftaranController::class, 'updateStatus'])->name('update-status');
    Route::delete('hapus/{id}', [PendaftaranController::class, 'destroy'])->name('destroy');
    Route::get('download-pdf/{id}', [PendaftaranController::class, 'downloadPDF'])->name('download-pdf');
    Route::get('view-dokumen/{id}', [PendaftaranController::class, 'viewDokumenData'])->name('view-dokumen');
});

// Kelola Staff/Guru
Route::prefix('staff')->name('staff.')->group(function () {
    // Route untuk kelola guru & staff
    Route::get('/', [StaffController::class, 'staff'])->name('index');
    Route::post('/', [StaffController::class, 'store'])->name('store');
    Route::get('/{guruStaff}', [StaffController::class, 'show'])->name('show');
    Route::get('/{guruStaff}/edit', [StaffController::class, 'edit'])->name('edit');
    Route::put('/{guruStaff}', [StaffController::class, 'update'])->name('update');
    Route::delete('/{guruStaff}', [StaffController::class, 'destroy'])->name('destroy');
});

// Kelola Gallery
Route::prefix('gallery')->name('gallery.')->group(function () {
    Route::get('/', [GaleriController::class, 'index'])->name('index');
    Route::post('/', [GaleriController::class, 'store'])->name('store');
    Route::get('/{gallery}', [GaleriController::class, 'show'])->name('kepsek.gallery.show');
    Route::get('/{galeri}/edit', [GaleriController::class, 'edit'])->name('edit');
    Route::put('/{galeri}', [GaleriController::class, 'update'])->name('update');
    Route::delete('/{galeri}/delete', [GaleriController::class, 'destroy'])->name('destroy');
});

// routes/web.php (dalam grup /kepsek/kalender-acara)
Route::prefix('kalender-acara')->name('kalender-acara.')->group(function () {
    Route::get('/', [KalenderAcaraController::class, 'index'])->name('index');
    // --- PINDAH KE ATAS ---
    Route::get('/events', [KalenderAcaraController::class, 'getEvents'])->name('events');
    // --- PINDAH KE ATAS ---

    Route::post('/', [KalenderAcaraController::class, 'store'])->name('store');
    Route::get('/{kalender_acara}', [KalenderAcaraController::class, 'show'])->name('show');
    Route::get('/{kalender_acara}/edit', [KalenderAcaraController::class, 'edit'])->name('edit');
    Route::put('/{kalender_acara}', [KalenderAcaraController::class, 'update'])->name('update');
    Route::delete('/{kalender_acara}', [KalenderAcaraController::class, 'destroy'])->name('destroy');
});

// Kelola Program Unggulan
Route::prefix('program-unggulan')->name('program-unggulan.')->group(function () {
    Route::get('/', [ProgramUnggulanController::class, 'index'])->name('index');
    Route::post('/', [ProgramUnggulanController::class, 'store'])->name('store');
    Route::get('/{programUnggulan}', [ProgramUnggulanController::class, 'show'])->name('show');
    Route::get('/{programUnggulan}/edit', [ProgramUnggulanController::class, 'edit'])->name('edit');
    Route::put('/{programUnggulan}', [ProgramUnggulanController::class, 'update'])->name('update');
    Route::delete('/{programUnggulan}', [ProgramUnggulanController::class, 'destroy'])->name('destroy');
});

// Kelola Biaya Pendidikan
Route::prefix('biaya-pendidikan')->name('biaya-pendidikan.')->group(function () {
    Route::get('/', [BiayaPendidikanController::class, 'index'])->name('index');
    Route::post('/', [BiayaPendidikanController::class, 'store'])->name('store');
    Route::get('/{biayaPendidikan}/edit', [BiayaPendidikanController::class, 'edit'])->name('edit');
    Route::put('/{biayaPendidikan}', [BiayaPendidikanController::class, 'update'])->name('update');
    Route::delete('/{biayaPendidikan}', [BiayaPendidikanController::class, 'destroy'])->name('destroy');
});

// Kelola Testimoni
Route::prefix('testimoni')->name('testimoni.')->group(function () {
    Route::get('/', [TestimoniController::class, 'index'])->name('index');
    Route::get('/{id}', [TestimoniController::class, 'show'])->name('show');
    Route::post('/{id}/approve', [TestimoniController::class, 'approve'])->name('approve');
    Route::post('/{id}/toggle-featured', [TestimoniController::class, 'toggleFeatured'])->name('toggle-featured');
    Route::delete('/{id}', [TestimoniController::class, 'destroy'])->name('destroy');
});

// Di dalam grup middleware kepsek
Route::prefix('fasilitas')->name('fasilitas.')->group(function () {
    Route::get('/', [FasilitasController::class, 'index'])->name('index');
    Route::post('/', [FasilitasController::class, 'store'])->name('store');
    Route::get('/{fasilitas}', [FasilitasController::class, 'show'])->name('show');
    Route::get('/{fasilitas}/edit', [FasilitasController::class, 'edit'])->name('edit');
    Route::put('/{fasilitas}', [FasilitasController::class, 'update'])->name('update');
    Route::delete('/{fasilitas}', [FasilitasController::class, 'destroy'])->name('destroy');
});

// Pengaturan Website (Site Setting)
Route::prefix('site-setting')->name('site-setting.')->group(function () {
    Route::get('/', [SiteSettingController::class, 'index'])->name('index');
    Route::put('/update', [SiteSettingController::class, 'update'])->name('update');
    Route::delete('/remove-image', [SiteSettingController::class, 'removeImage'])->name('remove-image');
});

// Kelola Sampah / Trash Management
Route::prefix('sampah')->name('sampah.')->group(function () {
    // Main page
    Route::get('/', [SampahController::class, 'index'])->name('index');

    // Get statistics
    Route::get('/statistics', [SampahController::class, 'getStatistics'])->name('statistics');

    // Get trashed data by type
    Route::get('/pendaftaran', [SampahController::class, 'getPendaftaran'])->name('pendaftaran');
    Route::get('/users', [SampahController::class, 'getUsers'])->name('users');
    Route::get('/staff', [SampahController::class, 'getStaff'])->name('staff');
    Route::get('/kalender', [SampahController::class, 'getKalender'])->name('kalender');

    // Restore actions
    Route::post('/pendaftaran/{id}/restore', [SampahController::class, 'restorePendaftaran'])->name('pendaftaran.restore');
    Route::post('/users/{id}/restore', [SampahController::class, 'restoreUser'])->name('users.restore');
    Route::post('/staff/{id}/restore', [SampahController::class, 'restoreStaff'])->name('staff.restore');
    Route::post('/kalender/{id}/restore', [SampahController::class, 'restoreKalender'])->name('kalender.restore');

    // Force delete actions
    Route::delete('/pendaftaran/{id}/force-delete', [SampahController::class, 'forceDeletePendaftaran'])->name('pendaftaran.force-delete');
    Route::delete('/users/{id}/force-delete', [SampahController::class, 'forceDeleteUser'])->name('users.force-delete');
    Route::delete('/staff/{id}/force-delete', [SampahController::class, 'forceDeleteStaff'])->name('staff.force-delete');
    Route::delete('/kalender/{id}/force-delete', [SampahController::class, 'forceDeleteKalender'])->name('kalender.force-delete');

    // Empty trash by category
    Route::delete('/{type}/empty', [SampahController::class, 'emptyTrash'])->name('empty');

    // Empty all trash
    Route::delete('/empty-all', [SampahController::class, 'emptyAllTrash'])->name('empty-all');
});
