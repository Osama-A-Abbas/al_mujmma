<?php

namespace App\Observers;

use App\Models\Transaction;
use App\Services\Transaction\TransactionNotificationService;
use App\Models\User;
use App\Notifications\TransactionNotification;
use App\Jobs\Transaction\SendTransactionEmail;
class TransactionObserver
{
    protected $transactionService;

    public function __construct(TransactionNotificationService $transactionService)
    {
        $this->transactionService = $transactionService;
    }

    /**
     * Handle the Transaction "created" event.
     */
    public function created(Transaction $transaction)
    {
        // $this->transactionService->sendNotification($transaction);
        SendTransactionEmail::dispatch($transaction);
    }

    /**
     * Handle the Transaction "updated" event.
     */
    public function updated(Transaction $transaction): void
    {
        //
    }

    /**
     * Handle the Transaction "deleted" event.
     */
    public function deleted(Transaction $transaction): void
    {
        //
    }

    /**
     * Handle the Transaction "restored" event.
     */
    public function restored(Transaction $transaction): void
    {
        //
    }

    /**
     * Handle the Transaction "force deleted" event.
     */
    public function forceDeleted(Transaction $transaction): void
    {
        //
    }
}
