<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class RestoreDatabase extends Command
{
    protected $signature = 'db:restore {file}';
    protected $description = 'Restore database from backup file';

    public function handle()
    {
        $filename = $this->argument('file');
        $backupPath = storage_path('app/backups/' . $filename);
        
        if (!file_exists($backupPath)) {
            $this->error("Backup file not found: {$filename}");
            return;
        }
        
        if (!$this->confirm('This will overwrite the current database. Continue?')) {
            return;
        }
        
        $database = config('database.connections.mysql.database');
        $username = config('database.connections.mysql.username');
        $password = config('database.connections.mysql.password');
        $host = config('database.connections.mysql.host');
        
        $command = sprintf(
            'mysql --user=%s --password=%s --host=%s %s < %s',
            escapeshellarg($username),
            escapeshellarg($password),
            escapeshellarg($host),
            escapeshellarg($database),
            escapeshellarg($backupPath)
        );
        
        exec($command, $output, $returnCode);
        
        if ($returnCode === 0) {
            $this->info("Database restored from: {$filename}");
        } else {
            $this->error('Restore failed');
        }
    }
}