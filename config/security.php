<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Content Security Policy
    |--------------------------------------------------------------------------
    */
    'csp' => [
        'default-src' => "'self'",
        'script-src' => "'self' 'unsafe-inline' 'unsafe-eval' https://js.stripe.com http://[::1]:5173 http://localhost:5173",
        'style-src' => "'self' 'unsafe-inline' https://fonts.googleapis.com https://fonts.bunny.net http://[::1]:5173 http://localhost:5173",
        'img-src' => "'self' data: https:",
        'font-src' => "'self' https://fonts.gstatic.com https://fonts.bunny.net",
        'connect-src' => "'self' https://api.stripe.com ws://[::1]:5173 ws://localhost:5173 http://[::1]:5173 http://localhost:5173",
        'frame-src' => "'none'",
        'object-src' => "'none'",
        'base-uri' => "'self'",
        'form-action' => "'self' http://127.0.0.1:8000 http://localhost:8000",
    ],

    /*
    |--------------------------------------------------------------------------
    | Security Headers
    |--------------------------------------------------------------------------
    */
    'headers' => [
        'X-Content-Type-Options' => 'nosniff',
        'X-Frame-Options' => 'DENY',
        'X-XSS-Protection' => '1; mode=block',
        'Referrer-Policy' => 'strict-origin-when-cross-origin',
        'Permissions-Policy' => 'camera=(), microphone=(), geolocation=()',
    ],

    /*
    |--------------------------------------------------------------------------
    | Input Sanitization
    |--------------------------------------------------------------------------
    */
    'sanitization' => [
        'allowed_tags' => '<p><br><strong><em><ul><ol><li><a><h1><h2><h3><h4><h5><h6>',
        'allowed_attributes' => 'href,title,alt,src',
        'max_input_length' => 10000,
    ],

    /*
    |--------------------------------------------------------------------------
    | Rate Limiting
    |--------------------------------------------------------------------------
    */
    'rate_limiting' => [
        'login_attempts' => 5,
        'login_decay_minutes' => 15,
        'api_requests_per_minute' => 60,
        'registration_per_hour' => 10,
    ],

    /*
    |--------------------------------------------------------------------------
    | File Upload Security
    |--------------------------------------------------------------------------
    */
    'file_upload' => [
        'allowed_extensions' => ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx'],
        'max_file_size' => 10 * 1024 * 1024, // 10MB
        'scan_for_viruses' => env('SCAN_UPLOADS', false),
        'quarantine_suspicious' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Session Security
    |--------------------------------------------------------------------------
    */
    'session' => [
        'timeout_minutes' => 15,
        'regenerate_on_login' => true,
        'secure_cookies' => env('SESSION_SECURE_COOKIES', true),
        'same_site' => 'strict',
    ],
];