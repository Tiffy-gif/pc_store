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
        // Share cart count with all views
        \Illuminate\Support\Facades\View::composer('*', function ($view) {
            $view->with('cartCount', session('cart_count', 0));
        });
    }
}
