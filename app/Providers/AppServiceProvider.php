<?php

namespace App\Providers;

use App\Support\Notifications;
use Illuminate\Support\Facades\View;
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
        // the layout gets the signed-in user's notifications (bell icon)
        View::composer('layout', fn($v) => $v->with('notes', auth()->check() ? Notifications::for(auth()->user()) : []));
    }
}
