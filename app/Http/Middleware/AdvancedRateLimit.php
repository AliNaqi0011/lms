<?php

namespace App\Http\Middleware;

use App\Services\LoggingService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;

class AdvancedRateLimit
{
    public function handle(Request $request, Closure $next, string $key = 'api', int $maxAttempts = 60, int $decayMinutes = 1)
    {
        $identifier = $this->resolveRequestSignature($request, $key);
        
        // Check if rate limit exceeded
        if (RateLimiter::tooManyAttempts($identifier, $maxAttempts)) {
            $this->logRateLimitExceeded($request, $identifier);
            
            return response()->json([
                'error' => 'Too many requests',
                'retry_after' => RateLimiter::availableIn($identifier)
            ], 429);
        }
        
        // Increment attempts
        RateLimiter::hit($identifier, $decayMinutes * 60);
        
        $response = $next($request);
        
        // Add rate limit headers
        $response->headers->add([
            'X-RateLimit-Limit' => $maxAttempts,
            'X-RateLimit-Remaining' => RateLimiter::remaining($identifier, $maxAttempts),
            'X-RateLimit-Reset' => RateLimiter::availableIn($identifier)
        ]);
        
        return $response;
    }

    private function resolveRequestSignature(Request $request, string $key): string
    {
        $user = $request->user();
        
        if ($user) {
            return "rate_limit:{$key}:user:{$user->id}";
        }
        
        return "rate_limit:{$key}:ip:" . $request->ip();
    }

    private function logRateLimitExceeded(Request $request, string $identifier): void
    {
        LoggingService::logSecurity('rate_limit_exceeded', [
            'identifier' => $identifier,
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'endpoint' => $request->path(),
            'method' => $request->method()
        ]);
    }
}