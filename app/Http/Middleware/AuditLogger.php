<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AuditLogger
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);
        
        // Log API requests for audit trail
        if ($request->is('api/*')) {
            $this->logApiRequest($request, $response);
        }
        
        return $response;
    }
    
    private function logApiRequest(Request $request, $response)
    {
        $logData = [
            'timestamp' => now()->toISOString(),
            'user_id' => auth()->id(),
            'user_email' => auth()->user()?->email,
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'status_code' => $response->getStatusCode(),
            'request_data' => $this->sanitizeData($request->all()),
        ];
        
        // Log based on status code
        if ($response->getStatusCode() >= 400) {
            Log::warning('API Request Failed', $logData);
        } else {
            Log::info('API Request', $logData);
        }
    }
    
    private function sanitizeData(array $data)
    {
        // Remove sensitive fields
        $sensitiveFields = ['password', 'password_confirmation', 'token', 'secret'];
        
        foreach ($sensitiveFields as $field) {
            if (isset($data[$field])) {
                $data[$field] = '[REDACTED]';
            }
        }
        
        return $data;
    }
}