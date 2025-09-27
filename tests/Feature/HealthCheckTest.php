<?php

namespace Tests\Feature;

use Tests\TestCase;

class HealthCheckTest extends TestCase
{
    public function test_health_check_endpoint_returns_status()
    {
        $response = $this->getJson('/api/health');
        
        $response->assertStatus(200)
                ->assertJsonStructure([
                    'status',
                    'timestamp',
                    'checks' => [
                        'database' => ['status'],
                        'cache' => ['status'],
                        'storage' => ['status'],
                        'memory' => ['status']
                    ]
                ]);
    }

    public function test_metrics_endpoint_returns_system_metrics()
    {
        $response = $this->getJson('/api/metrics');
        
        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data' => [
                        'timestamp',
                        'memory_usage',
                        'memory_peak',
                        'active_users'
                    ]
                ]);
    }

    public function test_version_endpoint_returns_app_info()
    {
        $response = $this->getJson('/api/version');
        
        $response->assertStatus(200)
                ->assertJsonStructure([
                    'app_name',
                    'version',
                    'environment',
                    'php_version',
                    'laravel_version',
                    'timestamp'
                ]);
    }
}