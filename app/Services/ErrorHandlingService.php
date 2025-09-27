<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Throwable;

class ErrorHandlingService
{
    public static function handleException(Throwable $e, string $context = '', array $data = []): array
    {
        $errorId = uniqid('err_');
        
        Log::error("Error [{$errorId}] in {$context}", [
            'error_id' => $errorId,
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'trace' => $e->getTraceAsString(),
            'user_id' => auth()->id(),
            'context_data' => $data,
        ]);

        return [
            'success' => false,
            'error_id' => $errorId,
            'message' => config('app.debug') ? $e->getMessage() : 'An error occurred. Please try again.',
            'user_message' => self::getUserFriendlyMessage($e)
        ];
    }

    public static function logAdminAction(string $action, array $data = []): void
    {
        Log::info("Admin Action: {$action}", [
            'user_id' => auth()->id(),
            'user_name' => auth()->user()->name,
            'action' => $action,
            'data' => $data,
            'ip' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'timestamp' => now()
        ]);
    }

    private static function getUserFriendlyMessage(Throwable $e): string
    {
        $message = $e->getMessage();
        
        if (str_contains($message, 'SQLSTATE')) {
            return 'Database error occurred. Please contact support.';
        }
        
        if (str_contains($message, 'file_get_contents')) {
            return 'File operation failed. Please try again.';
        }
        
        if (str_contains($message, 'Connection refused')) {
            return 'Service temporarily unavailable. Please try again later.';
        }
        
        return 'An unexpected error occurred. Please try again.';
    }
}