<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;

class BackupDatabaseCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'backup:database {--path=} {--compress} {--tables=*}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create database backup with optional compression and table selection';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting database backup...');

        $dbConfig = config('database.connections.' . config('database.default'));
        $dbName = $dbConfig['database'];
        $dbHost = $dbConfig['host'];
        $dbPort = $dbConfig['port'];
        $dbUser = $dbConfig['username'];
        $dbPassword = $dbConfig['password'];

        // Generate filename
        $timestamp = Carbon::now()->format('Y-m-d_H-i-s');
        $filename = "backup_{$dbName}_{$timestamp}.sql";

        if ($this->option('compress')) {
            $filename .= '.gz';
        }

        // Determine backup path
        $backupPath = $this->option('path') ?: storage_path('backups');

        if (!is_dir($backupPath)) {
            mkdir($backupPath, 0755, true);
        }

        $fullPath = $backupPath . '/' . $filename;

        // Build mysqldump command
        $command = sprintf(
            'mysqldump --host=%s --port=%s --user=%s --password=%s --routines --triggers --single-transaction %s',
            escapeshellarg($dbHost),
            escapeshellarg($dbPort),
            escapeshellarg($dbUser),
            escapeshellarg($dbPassword),
            escapeshellarg($dbName)
        );

        // Add specific tables if provided
        $tables = $this->option('tables');
        if (!empty($tables)) {
            $command .= ' ' . implode(' ', array_map('escapeshellarg', $tables));
            $this->info('Backing up specific tables: ' . implode(', ', $tables));
        } else {
            $this->info('Backing up all tables');
        }

        // Add compression if requested
        if ($this->option('compress')) {
            $command .= ' | gzip';
        }

        // Complete command with output redirection
        $command .= ' > ' . escapeshellarg($fullPath);

        // Execute backup
        $this->info("Creating backup: {$filename}");

        $progressBar = $this->output->createProgressBar();
        $progressBar->start();

        $output = [];
        $returnVar = 0;

        exec($command, $output, $returnVar);

        $progressBar->finish();
        $this->newLine();

        if ($returnVar === 0 && file_exists($fullPath)) {
            $fileSize = $this->formatBytes(filesize($fullPath));
            $this->info("✅ Backup completed successfully!");
            $this->info("📁 File: {$fullPath}");
            $this->info("📊 Size: {$fileSize}");

            // Clean old backups (keep last 30 days)
            $this->cleanOldBackups($backupPath);

            // Log backup info
            $this->logBackupInfo($fullPath, $fileSize);

        } else {
            $this->error("❌ Backup failed!");
            if (!empty($output)) {
                $this->error("Error output: " . implode("\n", $output));
            }
            return 1;
        }

        return 0;
    }

    private function cleanOldBackups($backupPath)
    {
        $this->info('Cleaning old backups (keeping last 30 days)...');

        $files = glob($backupPath . '/backup_*.sql*');
        $cutoffDate = Carbon::now()->subDays(30);

        $deletedCount = 0;
        foreach ($files as $file) {
            $fileTime = Carbon::createFromTimestamp(filemtime($file));

            if ($fileTime->lt($cutoffDate)) {
                unlink($file);
                $deletedCount++;
                $this->line("Deleted old backup: " . basename($file));
            }
        }

        if ($deletedCount > 0) {
            $this->info("🗑️  Deleted {$deletedCount} old backup files");
        } else {
            $this->info("No old backups to clean");
        }
    }

    private function logBackupInfo($filePath, $fileSize)
    {
        $logEntry = [
            'timestamp' => Carbon::now()->toISOString(),
            'file' => basename($filePath),
            'full_path' => $filePath,
            'size' => $fileSize,
            'database' => config('database.connections.' . config('database.default'))['database'],
            'status' => 'success'
        ];

        $logFile = storage_path('logs/backup.log');
        file_put_contents(
            $logFile,
            json_encode($logEntry) . "\n",
            FILE_APPEND | LOCK_EX
        );
    }

    private function formatBytes($bytes, $precision = 2)
    {
        $units = array('B', 'KB', 'MB', 'GB', 'TB');

        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, $precision) . ' ' . $units[$i];
    }
}
