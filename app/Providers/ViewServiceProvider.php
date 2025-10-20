<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Http\View\Composers\SiteSettingComposer;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register bindings in the container.
     */
    public function boot(): void
    {
        // Bikin composer global untuk semua view
        View::composer('*', SiteSettingComposer::class);
    }
}
