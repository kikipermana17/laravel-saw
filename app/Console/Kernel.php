<?php

namespace App\Console;

use App\Console\Commands\GenerateDemoData;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // $schedule->command('inspire')->hourly();
        // $schedule->command('absensi:tandai-alpa')->dailyAt('17:01');
        $schedule->command('absensi:tandai-alpa')
            ->dailyAt('17:30')
            ->appendOutputTo(storage_path('logs/tandai_alpa.log'));
        $schedule->command('generate:kinerja')
            ->monthlyOn(30, '23:45')
            ->appendOutputTo(storage_path('logs/generate_kinerja.log'));
        $schedule->command('backup:database')
            ->weekly()
            ->sundays()
            ->at('02:00')
            ->appendOutputTo(storage_path('logs/backup.log'));
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
