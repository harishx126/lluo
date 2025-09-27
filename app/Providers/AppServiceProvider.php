<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL; // ⬅️ Ensure this is imported
use Illuminate\Support\Facades\Request; 
    // ⬅️ Ensure this is imported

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
        // 1. Check if the environment is production
        if (config('app.env') === 'production') {
            
            // 2. Use the global request() helper function to get the instance
            // and check the 'X-Forwarded-Proto' header set by the proxy (like Railway).
            if (request()->header('X-Forwarded-Proto') === 'https') {
                
                // 3. Force the URL generator to use HTTPS
                URL::forceScheme('https');
            }
        }
    }
}