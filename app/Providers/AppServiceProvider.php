<?php

namespace App\Providers;

use App\Listeners\QueryLogListener;
use App\Models\SystemLog;
use App\Observers\SystemLogObserver;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        SystemLog::observe(SystemLogObserver::class);

        Event::listen(QueryExecuted::class, QueryLogListener::class);
    }
}
