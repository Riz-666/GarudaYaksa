<?php

namespace App\Providers;

use App\Models\Galeri;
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
        // --- View Composer untuk Kepsek ---
        View::composer('kepsek.kepsek-layouts.kepsek-sidebar', function ($view) {
            if (auth()->check() && auth()->user()->role === 'kepsek') {
                $pendaftaran = Pendaftaran::where('created_at', '>', Session::get('last_viewed_pendaftaran', now()->subDay()))
                    ->where('status', 'diajukan')
                    ->count();

                $testimoni = Testimoni::where('created_at', '>', Session::get('last_viewed_testimoni', now()->subDay()))
                    ->whereNull('approved_at')
                    ->count();

                $gallery = Galeri::where('created_at', '>', Session::get('last_viewed_gallery', now()->subDay()))
                    ->where('status', 'menunggu')
                    ->count();

                // TAMBAHAN BARU: Hitung pengguna baru
                $pengguna = User::where('created_at', '>', Session::get('last_viewed_pengguna', now()->subDay()))
                    ->count();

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
                $lastViewedStatusOrtu = Session::get('last_viewed_status_ortu', now()->subDay());

                $jumlahNotifikasi = Pendaftaran::where('user_id', auth()->id())
                    ->whereIn('status', ['diproses', 'diterima', 'ditolak'])
                    ->where('updated_at', '>', $lastViewedStatusOrtu)
                    ->count();

                $view->with('jumlahNotifikasiSidebar', $jumlahNotifikasi);
            } else {
                $view->with('jumlahNotifikasiSidebar', 0);
            }
        });
    }
}
