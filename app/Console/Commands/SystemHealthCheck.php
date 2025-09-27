<?php

namespace App\Console\Commands;

use App\Services\MonitoringService;
use App\Services\LoggingService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SystemHealthCheck extends Command
{
    protected $signature = 'system:health-check {--alert : Send alerts for unhealthy status}';
    protected $description = 'Check system health and optionally send alerts';

    public function handle()
    {
        $this->info('Running system health check...');
        
        $health = MonitoringService::checkSystemHealth();
        
        $this->displayHealthStatus($health);
        
        if ($health['status'] !== 'healthy') {
            LoggingService::logSecurity('system_unhealthy', $health);
            
            if ($this->option('alert')) {
                $this->sendHealthAlert($health);
            }
            
            return Command::FAILURE;
        }
        
        $this->info('✅ System is healthy');
        return Command::SUCCESS;
    }

    private function displayHealthStatus(array $health): void
    {
        $this->line("Overall Status: {$health['status']}");
        $this->line("Timestamp: {$health['timestamp']}");
        $this->newLine();
        
        foreach ($health['checks'] as $check => $result) {
            $status = $result['status'];
            $icon = match($status) {
                'ok' => '✅',
                'warning' => '⚠️',
                'error' => '❌',
                default => '❓'
            };
            
            $this->line("{$icon} {$check}: {$status}");
            
            if (isset($result['message'])) {
                $this->line("   Message: {$result['message']}");
            }
            
            if (isset($result['response_time'])) {
                $this->line("   Response Time: {$result['response_time']}ms");
            }
            
            if (isset($result['usage_percent'])) {
                $this->line("   Usage: {$result['usage_percent']}%");
            }
        }
    }

    private function sendHealthAlert(array $health): void
    {
        try {
            // In production, send to admin email
            $adminEmail = config('mail.admin_email', 'admin@islamiclms.com');
            
            // For now, just log the alert
            LoggingService::logSecurity('health_alert_sent', [
                'recipient' => $adminEmail,
                'health_status' => $health
            ]);
            
            $this->warn('Health alert logged (email sending not configured)');
        } catch (\Exception $e) {
            $this->error('Failed to send health alert: ' . $e->getMessage());
        }
    }
}