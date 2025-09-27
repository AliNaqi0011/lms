<?php

namespace App\Http\Controllers;

use App\Services\MonitoringService;
use Illuminate\Http\Request;

class HealthController extends Controller
{
    public function check()
    {
        $health = MonitoringService::getSystemHealth();
        $overall = $this->determineOverallHealth($health);

        return response()->json([
            'status' => $overall,
            'timestamp' => now(),
            'services' => $health,
            'version' => config('app.version', '1.0.0'),
        ], $overall === 'healthy' ? 200 : 503);
    }

    public function metrics()
    {
        $metrics = MonitoringService::logPerformanceMetrics();
        
        return response()->json([
            'metrics' => $metrics,
            'timestamp' => now(),
        ]);
    }

    public function version()
    {
        return response()->json([
            'version' => config('app.version', '1.0.0'),
            'environment' => app()->environment(),
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
        ]);
    }

    private function determineOverallHealth($health)
    {
        foreach ($health as $service) {
            if (isset($service['status']) && $service['status'] === 'unhealthy') {
                return 'unhealthy';
            }
        }
        return 'healthy';
    }
}