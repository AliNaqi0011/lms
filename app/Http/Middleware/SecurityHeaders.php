<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Skip CSP in development
        if (app()->environment('local')) {
            return $response;
        }

        // Security headers
        $headers = config('security.headers', []);
        
        foreach ($headers as $header => $value) {
            $response->headers->set($header, $value);
        }

        // Content Security Policy
        $csp = config('security.csp', []);
        if (!empty($csp)) {
            $cspString = '';
            foreach ($csp as $directive => $value) {
                $cspString .= $directive . ' ' . $value . '; ';
            }
            $response->headers->set('Content-Security-Policy', trim($cspString));
        }

        return $response;
    }
}