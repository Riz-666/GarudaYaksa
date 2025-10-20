<?php

namespace App\Http\Middleware;

use App\Models\Pendaftaran;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Session; // Tambahkan ini
use Symfony\Component\HttpFoundation\Response;

class ShareOrtuNotificationData
{
    public function handle(Request $request, Closure $next): Response
    {
        $jumlahNotifikasi = 0;

        // Periksa apakah user login dan adalah ortu
        if (Auth::check() && Auth::user()->role === 'ortu') {
            // Periksa apakah notifikasi telah ditandai sebagai dilihat dalam sesi ini
            // Misalnya, jika session 'notifications_read_at' disetel dan lebih baru dari notifikasi terbaru
            // Atau jika 'notifications_viewed' disetel
            $notificationsReadAt = Session::get('notifications_read_at');

            if ($notificationsReadAt) {
                 // Jika session disetel, anggap tidak ada notifikasi baru sejak saat itu
                 // Kita bisa memilih untuk tetap menampilkan notifikasi jika ada yang lebih baru dari waktu ini
                 $jumlahNotifikasi = Pendaftaran::where('user_id', Auth::id())
                     ->whereIn('status', ['diproses', 'diterima', 'ditolak'])
                     ->where('updated_at', '>', $notificationsReadAt) // Hanya notifikasi *setelah* session disetel
                     ->count();
            } else {
                 // Jika session belum disetel, hitung semua notifikasi yang belum dilihat sebelumnya
                 // (misalnya, yang diperbarui dalam 7 hari terakhir)
                 $jumlahNotifikasi = Pendaftaran::where('user_id', Auth::id())
                     ->whereIn('status', ['diproses', 'diterima', 'ditolak'])
                     ->where('updated_at', '>', now()->subDays(7))
                     ->count();
            }

            // Jika kita hanya ingin menandai "dilihat", bukan waktu spesifik:
            /*
            if (Session::get('notifications_viewed')) {
                 $jumlahNotifikasi = 0;
            } else {
                 $jumlahNotifikasi = Pendaftaran::where('user_id', Auth::id())
                     ->whereIn('status', ['diproses', 'diterima', 'ditolak'])
                     ->where('updated_at', '>', now()->subDays(7))
                     ->count();
            }
            */
        }

        // Share data ke semua view yang dirender dalam request ini
        View::share('jumlahNotifikasiSidebar', $jumlahNotifikasi);

        return $next($request);
    }
}
