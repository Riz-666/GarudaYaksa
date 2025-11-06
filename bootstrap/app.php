<?php

use App\Http\Middleware\ShareOrtuNotificationData;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Log;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php', // ✅ Route API utama di sini
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',

        // Role-based routes untuk WEB dan API
        then: function () {
            Route::middleware(['web', 'auth', 'role:ortu'])
                ->prefix('ortu')
                ->name('ortu.')
                ->group(function () {
                    Route::get('/profile/check-completion', [\App\Http\Controllers\ortu\ProfileController::class, 'checkCompletion'])->name('profile.check-completion');

                    Route::get('/profile/{id}', [\App\Http\Controllers\ortu\ProfileController::class, 'edit'])->name('profile.edit');

                    Route::put('/profile/update', [\App\Http\Controllers\ortu\ProfileController::class, 'update'])->name('profile.update');

                    Route::put('/profile/password', [\App\Http\Controllers\ortu\ProfileController::class, 'updatePassword'])->name('profile.password');
                });
            // ========== WEB ROUTES ==========
            Route::middleware(['web', 'auth', 'role:ortu', 'check.profile.complete', ShareOrtuNotificationData::class])
                ->prefix('ortu')
                ->name('ortu.')
                ->group(base_path('routes/ortu.php'));

            Route::middleware(['web', 'auth', 'role:guru'])
                ->prefix('guru')
                ->name('guru.')
                ->group(base_path('routes/guru.php'));

            Route::middleware(['web', 'auth', 'role:kepsek'])
                ->prefix('kepsek')
                ->name('kepsek.')
                ->group(base_path('routes/kepsek.php'));

            // ========== API ROUTES (Role-Based) ==========
            // ✅ Route API Kepsek - dengan middleware api group
            Route::middleware('api')->prefix('api/kepsek')->group(base_path('routes/api/api-kepsek.php'));

            // ✅ Route API Guru
            Route::middleware('api')->prefix('api/guru')->group(base_path('routes/api/api-guru.php'));

            // ✅ Route API Ortu
            Route::middleware('api')->prefix('api/ortu')->group(base_path('routes/api/api-ortu.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware) {
        // ✅ Alias middleware yang BENAR
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
            'check.profile.complete' => \App\Http\Middleware\CheckProfileComplete::class,
            'api_role' => \App\Http\Middleware\ApiRoleMiddleware::class,
            'simple.sanctum' => \App\Http\Middleware\SimpleSanctumAuth::class,
        ]);

        // ✅ JANGAN override api middleware group - biarkan default Laravel
        // Atau jika harus, pastikan tidak duplicate:
        // $middleware->group('api', [
        //     \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
        //     \Illuminate\Routing\Middleware\ThrottleRequests::class.':api',
        //     \Illuminate\Routing\Middleware\SubstituteBindings::class,
        // ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Custom exception logging
        $exceptions->report(function (Throwable $e) {
            Log::error('Application Error: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);
        });
    })
    ->create();
