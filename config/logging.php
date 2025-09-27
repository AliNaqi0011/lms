<?php

return [
    'default' => env('LOG_CHANNEL', 'stack'),

    'channels' => [
        'stack' => [
            'driver' => 'stack',
            'channels' => ['single', 'metrics', 'security'],
            'ignore_exceptions' => false,
        ],

        'single' => [
            'driver' => 'single',
            'path' => storage_path('logs/laravel.log'),
            'level' => env('LOG_LEVEL', 'debug'),
        ],

        'metrics' => [
            'driver' => 'single',
            'path' => storage_path('logs/metrics.log'),
            'level' => 'info',
        ],

        'security' => [
            'driver' => 'single',
            'path' => storage_path('logs/security.log'),
            'level' => 'warning',
        ],

        'api' => [
            'driver' => 'single',
            'path' => storage_path('logs/api.log'),
            'level' => 'info',
        ],

        'alerts' => [
            'driver' => 'single',
            'path' => storage_path('logs/alerts.log'),
            'level' => 'critical',
        ],

        'performance' => [
            'driver' => 'single',
            'path' => storage_path('logs/performance.log'),
            'level' => 'info',
        ],
    ],
];