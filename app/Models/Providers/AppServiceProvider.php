<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
// Tambahkan use statement ini untuk mengimpor kelas SiteSettingComposer
use App\Http\View\Composers\SiteSettingComposer; // <-- PENTING: Baris ini harus ada

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to your application's "home" route.
     *
     * Typically, users are redirected here after authentication.
     *
     * @var string
     */
    public const HOME = '/home'; // Bisa dihapus atau diganti jika redirect dinamis

    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     */
    public function boot(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        $this->routes(function () {
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            Route::middleware('web')
                ->group(base_path('routes/web.php'));

            // Muat route role setelah route web utama
            // Pastikan middleware 'role' sudah terdaftar di Kernel
            Route::middleware(['web', 'auth', 'role:ortu'])
                 ->group(base_path('routes/ortu.php'));

            Route::middleware(['web', 'auth', 'role:guru'])
                 ->group(base_path('routes/guru.php'));

            Route::middleware(['web', 'auth', 'role:kepsek'])
                 ->group(base_path('routes/kepsek.php'));
        });
    }
}
