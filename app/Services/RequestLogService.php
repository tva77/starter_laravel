<?php

namespace App\Services;

use App\Models\SystemRequestLog;
use App\Models\User;
use Illuminate\Http\Request;

class RequestLogService
{
    public function register(
        Request $request,
        ?User $user = null,
        ?string $endpoint = null,
        ?float $duration = null
    ): SystemRequestLog {
        $now = now();
        $isCli = php_sapi_name() === 'cli';

        return SystemRequestLog::create([
            'endpoint' => $endpoint,
            'logdate' => $now,
            'session_id' => session_id() ?: null,
            'user_id' => $user?->id,
            'login' => $user?->email,
            'access_ip' => $isCli ? '127.0.0.1' : $request->ip(),
            'class_name' => $request->route()?->getControllerClass() ?? '',
            'http_host' => $isCli ? 'cli' : $request->getHost(),
            'server_port' => $isCli ? '' : $request->getPort(),
            'request_uri' => $isCli ? 'artisan' : $request->getRequestUri(),
            'request_method' => $isCli ? 'CLI' : $request->getMethod(),
            'query_string' => $isCli ? '' : $request->getQueryString(),
            'request_headers' => $isCli ? [] : $request->headers->all(),
            'request_body' => $request->all(),
        ]);
    }
}
