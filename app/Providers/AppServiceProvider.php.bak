<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL; // ⬅️ Ensure this is imported
use Illuminate\Http\Request;       // ⬅️ Ensure this is imported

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
    public function boot()
    {
        // Check if the application is in production
        if (config('app.env') === 'production') {
            // Check the 'X-Forwarded-Proto' header set by the proxy (like Railway)
            if (Request::header('X-Forwarded-Proto') === 'https') {
                // Force the URL generator to use HTTPS for all generated links
                URL::forceScheme('https');
            }
        }
    }
}
