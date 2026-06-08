<?php

namespace App\Providers;

use App\Models\SystemLog;
use App\Observers\SystemLogObserver;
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
        SystemLog::observe(SystemLogObserver::class);
    }
}
