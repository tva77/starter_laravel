<?php

namespace App\Http\Middleware;

use App\Services\RequestLogService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class LogRequest
{
    private float $startTime;

    public function handle(Request $request, Closure $next): Response
    {
        $this->startTime = microtime(true);

        $response = $next($request);

        $isCli = php_sapi_name() === 'cli';
        $isApi = $request->is('api/*');

        if (!$isCli && !$isApi) {
            return $response;
        }

        $duration = microtime(true) - $this->startTime;

        try {
            $requestLogService = App::make(RequestLogService::class);
            $requestLogService->register(
                request: $request,
                user: $request->user(),
                endpoint: $request->route()?->getName() ?? $request->path(),
                duration: $duration
            );
        } catch (\Throwable) {
            // Silently ignore logging failures to avoid breaking the application.
        }

        return $response;
    }
}
