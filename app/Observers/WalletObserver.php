<?php

namespace App\Observers;

use App\Models\Wallet;
use App\Services\Transaction\TransactionNotificationService;

class WalletObserver
{
    /**
     * Handle the Wallet "created" event.
     */
    public function created(Wallet $wallet): void
    {
        //
    }

    /**
     * Handle the Wallet "updated" event.
     */
    public function updated(Wallet $wallet)
    {
        // // Check if balance was updated
        // if ($wallet->isDirty('balance')) {
        //     // Ensure wallet has a user and the user has transactions
        //     if ($wallet->user) {
        //         $transaction = $wallet->user->transactions->first(); // Get the first transaction of the user

        //         if ($transaction) {
        //             // Trigger notification
        //             $transactionNotificationService = new TransactionNotificationService();
        //             $transactionNotificationService->sendNotification($transaction);
        //         }
        //     }
        // }
    }

    /**
     * Handle the Wallet "deleted" event.
     */
    public function deleted(Wallet $wallet): void
    {
        //
    }

    /**
     * Handle the Wallet "restored" event.
     */
    public function restored(Wallet $wallet): void
    {
        //
    }

    /**
     * Handle the Wallet "force deleted" event.
     */
    public function forceDeleted(Wallet $wallet): void
    {
        //
    }
}
