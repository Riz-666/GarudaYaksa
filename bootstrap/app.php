<?php

use App\Http\Middleware\ShareOrtuNotificationData;
use App\Providers\AppServiceProvider;
use App\Providers\ViewServiceProvider;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;




return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        // Tambahkan routing untuk role-based routes
        then: function () {
            Route::middleware(['web', 'auth', 'role:ortu', 'check.profile.complete',ShareOrtuNotificationData::class,])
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
        }
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Alias middleware
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
            'check.profile.complete' => \App\Http\Middleware\CheckProfileComplete::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Custom exception logging
        $exceptions->report(function (Throwable $e) {
            Log::error('Application Error: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
        });
    })
    ->withProviders([
        ViewServiceProvider::class, // ← Tambahkan ini!
    ])
    ->create();
