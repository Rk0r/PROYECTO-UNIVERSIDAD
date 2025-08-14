<?php

namespace App\Providers;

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
        // ...existing code...
    if (file_exists(base_path('routes/breadcrumbs.php'))) {
        require base_path('routes/breadcrumbs.php');
    }
    }
}
