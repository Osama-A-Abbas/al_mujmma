<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Console\Commands\General\ClearExpiredOtps; // Import your custom command

class Kernel extends ConsoleKernel
{
    // Register the Artisan commands
    protected $commands = [
        ClearExpiredOtps::class, // Register your command here
    ];

    // Define the application's command schedule
    protected function schedule(Schedule $schedule)
    {
        // Schedule the command to run daily or hourly
        $schedule->command('otp:clear-expired')->hourly();
    }

    // Register additional commands
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');
    }
}
// php artisan schedule:run
