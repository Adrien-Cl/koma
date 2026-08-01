<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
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
        // resources/views/layouts/app.blade.php uses $slot, so it must be
        // registered as an anonymous component path for <x-layouts.app> to resolve.
        Blade::anonymousComponentPath(resource_path('views/layouts'), 'layouts');
    }
}
