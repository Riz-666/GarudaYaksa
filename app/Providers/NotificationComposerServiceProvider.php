<?php

namespace App\Providers;

use App\Models\Galeri;
use App\Models\KalenderAcara;
use App\Models\Pendaftaran;
use App\Models\Testimoni;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class NotificationComposerServiceProvider extends ServiceProvider
{
    public function boot()
    {
        View::composer('kepsek.kepsek-layouts.kepsek-sidebar', function ($view) {
            if (auth()->check() && auth()->user()->role === 'kepsek') {
                $userId = auth()->id();

                $pendaftaran = Pendaftaran::where('created_at', '>', Session::get('last_viewed_pendaftaran', now()->subDay()))
                    ->where('status', 'diajukan')
                    ->count();

                $testimoni = Testimoni::where('created_at', '>', Session::get('last_viewed_testimoni', now()->subDay()))
                    ->whereNull('approved_at')
                    ->count();

                $gallery = Galeri::where('created_at', '>', Session::get('last_viewed_gallery', now()->subDay()))
                    ->where('status', 'menunggu')
                    ->count();

                // UBAH BAGIAN INI: Pakai Cache
                $cacheKey = 'last_viewed_pengguna_' . $userId;
                $lastViewedPengguna = \Cache::get($cacheKey, now()->subDay());

                $pengguna = User::where('role', 'ortu')->where('created_at', '>', $lastViewedPengguna)->count();

                $view->with(compact('pendaftaran', 'testimoni', 'gallery', 'pengguna'));
            } else {
                $view->with([
                    'pendaftaran' => 0,
                    'testimoni' => 0,
                    'gallery' => 0,
                    'pengguna' => 0,
                ]);
            }
        });

        // --- View Composer untuk Guru ---
        View::composer('guru.guru-layouts.guru-sidebar', function ($view) {
            if (auth()->check() && auth()->user()->role === 'guru') {
                $userId = auth()->id();

                $lastViewedGalleryGuru = Session::get('last_viewed_gallery_guru', now()->subYear());
                $viewedGalleryIds = Session::get('viewed_gallery_ids_guru', []);

                $gallery = Galeri::where('user_id', $userId)
                    ->whereIn('status', ['disetujui', 'revisi', 'ditolak'])
                    ->where('updated_at', '>', $lastViewedGalleryGuru)
                    ->whereNotIn('id', $viewedGalleryIds)
                    ->count();

                $pendaftaran = 0;
                $testimoni = 0;

                $view->with(compact('pendaftaran', 'testimoni', 'gallery'));
            } else {
                $view->with([
                    'pendaftaran' => 0,
                    'testimoni' => 0,
                    'gallery' => 0,
                ]);
            }
        });

        // --- View Composer untuk Ortu ---
        View::composer('ortu.ortu-layouts.ortu-sidebar', function ($view) {
            if (auth()->check() && auth()->user()->role === 'ortu') {
                // Notifikasi Pendaftaran
                $lastViewedStatusOrtu = Session::get('last_viewed_status_ortu', now()->subDay());
                $jumlahNotifikasi = Pendaftaran::where('user_id', auth()->id())
                    ->whereIn('status', ['diproses', 'diterima', 'ditolak'])
                    ->where('updated_at', '>', $lastViewedStatusOrtu)
                    ->count();

                // TAMBAHAN BARU: Notifikasi Kalender Acara
                $lastViewedKalenderOrtu = Session::get('last_viewed_kalender_ortu', now()->subDay());
                $jumlahNotifikasiKalender = KalenderAcara::where('created_at', '>', $lastViewedKalenderOrtu)->count();

                $view->with([
                    'jumlahNotifikasiSidebar' => $jumlahNotifikasi,
                    'jumlahNotifikasiKalender' => $jumlahNotifikasiKalender,
                ]);
            } else {
                $view->with([
                    'jumlahNotifikasiSidebar' => 0,
                    'jumlahNotifikasiKalender' => 0,
                ]);
            }
        });
    }
}
