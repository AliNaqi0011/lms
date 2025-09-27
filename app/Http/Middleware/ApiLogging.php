<?php

namespace App\Http\Middleware;

use App\Services\LoggingService;
use Closure;
use Illuminate\Http\Request;

class ApiLogging
{
    public function handle(Request $request, Closure $next)
    {
        $startTime = microtime(true);
        
        $response = $next($request);
        
        $duration = microtime(true) - $startTime;
        
        // Log API request
        LoggingService::logApiRequest($request, $response);
        
        // Log performance if slow
        if ($duration > 1.0) {
            LoggingService::logPerformance('API Request', $duration, [
                'endpoint' => $request->path(),
                'method' => $request->method()
            ]);
        }
        
        return $response;
    }
}