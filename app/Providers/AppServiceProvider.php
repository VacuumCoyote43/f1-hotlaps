<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Jenssegers\Agent\Agent;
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
        $agent = new Agent();
        Paginator::useBootstrap();

        view()->share('isMobile', $agent->isMobile());

        view()->composer('*', function ($view)
        {
                $view->with('user_admin', Auth::user());
        });
    }
}
