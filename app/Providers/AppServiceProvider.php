<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL; // Tambahan
use Illuminate\Support\Facades\View;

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
        // Tambahan: Paksa HTTPS di production biar CSS/JS gak diblokir browser
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
        }

        // Unread notification count for the nav bars (one query per page).
        View::composer(['layouts.navigation', 'layouts.bottom-nav'], function ($view) {
            $view->with('unreadNotifications', auth()->check() ? auth()->user()->unreadNotifications()->count() : 0);
        });
    }
}