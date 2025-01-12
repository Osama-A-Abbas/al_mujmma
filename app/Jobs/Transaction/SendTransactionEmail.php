<?php

namespace App\Jobs\Transaction;

use App\Mail\TransactionMail;
use App\Models\Transaction;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use App\Notifications\TransactionNotification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Services\Transaction\TransactionNotificationService;

class SendTransactionEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $transaction;

    /**
     * Create a new job instance.
     *
     * @param Transaction $transaction
     */
    public function __construct(Transaction $transaction)
    {
        $this->transaction = $transaction;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        // Resolve the service here
        $transactionService = app(TransactionNotificationService::class);

        // Call the service to handle the notification
        $transactionService->sendNotification($this->transaction);
    }
}