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
        if (config('app.env') === 'production') {
            // Use the Request FACADE to call the static header() method
            if (Request::header('X-Forwarded-Proto') === 'https') { 
                URL::forceScheme('https');
            }
        }
    }
}
