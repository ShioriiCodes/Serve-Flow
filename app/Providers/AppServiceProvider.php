<?php

namespace App\Providers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Load helpers (ensures media_url() exists even if composer autoload wasn't regenerated on server)
        $helperFile = app_path('Helpers.php');
        if (file_exists($helperFile)) {
            require_once $helperFile;
        }

        // Ensure menu image directory exists so uploads work (local and deployed)
        try {
            Storage::disk('public')->makeDirectory('menu');
        } catch (\Throwable) {
            // Ignore if not writable; controller will show error on upload
        }
    }
}
