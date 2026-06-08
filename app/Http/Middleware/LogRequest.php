<?php

namespace App\Http\Middleware;

use App\Services\LogService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LogRequest
{
    public function __construct(
        private LogService $logService
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        
        if (in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
            $this->logService->log(
                user: $request->user(),
                action: strtolower($request->method()) . '_request',
                ipAddress: $request->ip(),
                userAgent: $request->userAgent()
            );
        }

        return $response;
    }
}
