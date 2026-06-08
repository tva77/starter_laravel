<?php

namespace App\Observers;

use App\Models\SystemLog;

class SystemLogObserver
{
    public function created(SystemLog $log): void
    {
        SystemLog::where('created_at', '<', now()->subDays(90))->delete();
    }
}
