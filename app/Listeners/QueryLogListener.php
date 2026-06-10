<?php

namespace App\Listeners;

use App\Services\SqlLogService;
use Illuminate\Database\Events\QueryExecuted;

class QueryLogListener
{
    public function __construct(private SqlLogService $sqlLogService) {}

    public function handle(QueryExecuted $event): void
    {
        $this->sqlLogService->register(
            $event->sql,
            $event->bindings,
            $event->time
        );
    }
}
