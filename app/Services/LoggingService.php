<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

class LoggingService
{
    public static function logError(\Throwable $exception, string $context = '', array $extra = [])
    {
        $data = [
            'message' => $exception->getMessage(),
            'file' => $exception->getFile(),
            'line' => $exception->getLine(),
            'trace' => $exception->getTraceAsString(),
            'context' => $context,
            'user_id' => auth()->id(),
            'timestamp' => now()->toISOString(),
            ...$extra
        ];

        Log::error('Application Error', $data);
        
        return uniqid('err_');
    }

    public static function logSecurity(string $event, array $data = [])
    {
        $logData = [
            'event' => $event,
            'user_id' => auth()->id(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'timestamp' => now()->toISOString(),
            ...$data
        ];

        Log::channel('security')->warning('Security Event', $logData);
    }

    public static function logApiRequest(Request $request, $response = null)
    {
        $data = [
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'user_id' => auth()->id(),
            'response_status' => $response ? $response->getStatusCode() : null,
            'timestamp' => now()->toISOString()
        ];

        Log::channel('api')->info('API Request', $data);
    }

    public static function logPerformance(string $operation, float $duration, array $context = [])
    {
        if ($duration > 1.0) { // Log slow operations
            Log::channel('performance')->warning('Slow Operation', [
                'operation' => $operation,
                'duration' => $duration,
                'context' => $context,
                'timestamp' => now()->toISOString()
            ]);
        }
    }
}