<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class InputSanitization
{
    /**
     * Handle an incoming request and sanitize input data
     */
    public function handle(Request $request, Closure $next)
    {
        // Sanitize all input data
        $input = $request->all();
        $sanitized = $this->sanitizeArray($input);
        $request->merge($sanitized);

        return $next($request);
    }

    /**
     * Recursively sanitize array data
     */
    private function sanitizeArray($data)
    {
        if (is_array($data)) {
            return array_map([$this, 'sanitizeArray'], $data);
        }

        if (is_string($data)) {
            // Remove script tags and encode special characters
            $data = strip_tags($data, '<p><br><strong><em><ul><ol><li>');
            $data = htmlspecialchars($data, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            return trim($data);
        }

        return $data;
    }
}