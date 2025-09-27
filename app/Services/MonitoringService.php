<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class MonitoringService
{
    public static function logPerformanceMetrics()
    {
        $metrics = [
            'memory_usage' => memory_get_usage(true),
            'peak_memory' => memory_get_peak_usage(true),
            'execution_time' => microtime(true) - LARAVEL_START,
            'database_queries' => count(DB::getQueryLog()),
            'cache_hits' => Cache::get('cache_hits', 0),
            'active_users' => self::getActiveUsers(),
        ];

        Log::channel('metrics')->info('Performance Metrics', $metrics);
        
        return $metrics;
    }

    public static function logSecurityEvent($event, $data = [])
    {
        Log::channel('security')->warning("Security Event: {$event}", [
            'event' => $event,
            'data' => $data,
            'ip' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'user_id' => auth()->id(),
            'timestamp' => now(),
        ]);
    }

    public static function logApiRequest($request, $response)
    {
        Log::channel('api')->info('API Request', [
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'status' => $response->getStatusCode(),
            'response_time' => microtime(true) - LARAVEL_START,
            'user_id' => auth()->id(),
            'ip' => $request->ip(),
        ]);
    }

    public static function getSystemHealth()
    {
        return [
            'database' => self::checkDatabase(),
            'redis' => self::checkRedis(),
            'storage' => self::checkStorage(),
            'queue' => self::checkQueue(),
            'memory' => self::getMemoryUsage(),
            'disk' => self::getDiskUsage(),
        ];
    }

    private static function checkDatabase()
    {
        try {
            DB::connection()->getPdo();
            return ['status' => 'healthy', 'response_time' => self::measureDbResponseTime()];
        } catch (\Exception $e) {
            return ['status' => 'unhealthy', 'error' => $e->getMessage()];
        }
    }

    private static function checkRedis()
    {
        try {
            Cache::store('redis')->put('health_check', 'ok', 1);
            return ['status' => 'healthy'];
        } catch (\Exception $e) {
            return ['status' => 'unhealthy', 'error' => $e->getMessage()];
        }
    }

    private static function checkStorage()
    {
        $path = storage_path();
        return [
            'status' => is_writable($path) ? 'healthy' : 'unhealthy',
            'free_space' => disk_free_space($path),
            'total_space' => disk_total_space($path),
        ];
    }

    private static function checkQueue()
    {
        try {
            $failed = DB::table('failed_jobs')->count();
            return [
                'status' => $failed < 10 ? 'healthy' : 'warning',
                'failed_jobs' => $failed,
            ];
        } catch (\Exception $e) {
            return ['status' => 'unhealthy', 'error' => $e->getMessage()];
        }
    }

    private static function getMemoryUsage()
    {
        return [
            'current' => memory_get_usage(true),
            'peak' => memory_get_peak_usage(true),
            'limit' => ini_get('memory_limit'),
        ];
    }

    private static function getDiskUsage()
    {
        $path = base_path();
        return [
            'free' => disk_free_space($path),
            'total' => disk_total_space($path),
            'used_percentage' => round((1 - disk_free_space($path) / disk_total_space($path)) * 100, 2),
        ];
    }

    private static function getActiveUsers()
    {
        return Cache::remember('active_users_count', 300, function () {
            return DB::table('sessions')
                ->where('last_activity', '>', now()->subMinutes(15)->timestamp)
                ->count();
        });
    }

    private static function measureDbResponseTime()
    {
        $start = microtime(true);
        DB::select('SELECT 1');
        return round((microtime(true) - $start) * 1000, 2); // ms
    }

    public static function alertIfThresholdExceeded($metrics)
    {
        $thresholds = [
            'memory_usage' => 512 * 1024 * 1024, // 512MB
            'execution_time' => 5.0, // 5 seconds
            'database_queries' => 100,
        ];

        foreach ($thresholds as $metric => $threshold) {
            if (isset($metrics[$metric]) && $metrics[$metric] > $threshold) {
                self::sendAlert($metric, $metrics[$metric], $threshold);
            }
        }
    }

    private static function sendAlert($metric, $value, $threshold)
    {
        Log::channel('alerts')->critical("Threshold Exceeded", [
            'metric' => $metric,
            'value' => $value,
            'threshold' => $threshold,
            'timestamp' => now(),
        ]);

        // Send email/Slack notification here
    }
}