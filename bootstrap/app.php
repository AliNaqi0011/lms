<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',

    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->api(prepend: [
            \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
        ]);
        
        $middleware->api(append: [
            \App\Http\Middleware\AuditLogger::class,
            \App\Http\Middleware\InputSanitization::class,
            \App\Http\Middleware\ApiLogging::class,
        ]);
        
        $middleware->alias([
            'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'teacher' => \App\Http\Middleware\TeacherMiddleware::class,
            'student' => \App\Http\Middleware\StudentMiddleware::class,
            'role' => \App\Http\Middleware\RoleMiddleware::class,
            'security.headers' => \App\Http\Middleware\SecurityHeaders::class,
            'log.admin' => \App\Http\Middleware\LogAdminActions::class,
            'audit.log' => \App\Http\Middleware\AuditLogger::class,
            'sanitize.input' => \App\Http\Middleware\InputSanitization::class,
            'api.logging' => \App\Http\Middleware\ApiLogging::class,
            'rate.limit.advanced' => \App\Http\Middleware\AdvancedRateLimit::class,
        ]);
        
        $middleware->web(append: [
            \App\Http\Middleware\SecurityHeaders::class,
            \App\Http\Middleware\InputSanitization::class,
        ]);
        
        $middleware->throttleApi('60,1');
        
        $middleware->validateCsrfTokens(except: [
            'api/*',
        ]);
        
        $middleware->encryptCookies(except: [
            //
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (\Throwable $e, $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => config('app.debug') ? $e->getMessage() : 'Server Error',
                    'error_id' => uniqid('api_err_')
                ], 500);
            }
            
            \Log::error('Unhandled Exception', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'user_id' => auth()->id(),
                'url' => $request->fullUrl(),
                'method' => $request->method()
            ]);
        });
    })->create();
