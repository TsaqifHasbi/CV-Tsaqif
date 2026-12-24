<?php

namespace App\Providers;

use Illuminate\Support\Facades\Vite;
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
        Vite::prefetch(concurrency: 3);
        if ($this->app->environment('production')) {
            \URL::forceScheme('https');
        }

        // Ensure MySQL connections are promptly closed after every serverless HTTP request to avoid max_user_connections
        $this->app->terminating(function () {
            \Illuminate\Support\Facades\DB::disconnect();
        });
    }
}
