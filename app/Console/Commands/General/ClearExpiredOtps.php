<?php

namespace App\Console\Commands\General;

use Illuminate\Console\Command;
use App\Models\User;

class ClearExpiredOtps extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'otp:clear-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clear expired OTPs from users table';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        User::where('otp_expires_at', '<', now())->update([
            'otp_generated' => null,
            'otp_expires_at' => null,
        ]);

        $this->info('Expired OTPs cleared successfully.');
    }
}
