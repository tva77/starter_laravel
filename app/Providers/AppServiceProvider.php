<?php

namespace App\Providers;

use App\Listeners\QueryLogListener;
use App\Models\PersonalAccessToken;
use App\Models\SystemLog;
use App\Observers\SystemLogObserver;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Laravel\Sanctum\Sanctum;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Sanctum::usePersonalAccessTokenModel(PersonalAccessToken::class);

        SystemLog::observe(SystemLogObserver::class);

        Event::listen(QueryExecuted::class, QueryLogListener::class);
    }
}
