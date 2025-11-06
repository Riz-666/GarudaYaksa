<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Pastikan user sudah login
        if (! Auth::check()) {
            return redirect()->route('login'); // Arahkan ke login jika belum login
        }

        $user = Auth::user();

        // Periksa apakah role user ada dalam daftar role yang diperbolehkan
        if (! in_array($user->role, $roles)) {
            // Jika role tidak cocok, bisa redirect atau abort
            // Contoh: abort(403, 'Unauthorized.');

            // --- Modifikasi Mulai ---
            switch ($user->role) {
                case 'kepsek': 
                    $dashboardUrl = '/kepsek/dashboard';
                    break;
                case 'guru':
                    $dashboardUrl = '/guru/dashboard';
                    break;
                case 'ortu':
                    $dashboardUrl = '/ortu/dashboard';
                    break;
                default:
                    // Jika role tidak dikenali, arahkan ke default (bisa ke home atau login)
                    $dashboardUrl = '/';
                    break;
            }

            return redirect($dashboardUrl)->with('error', 'Terjadi Kesalahan Saat Memuat Halaman.');
            // --- Modifikasi Selesai ---
        }

        return $next($request);
    }
}
