<?php

namespace App\Observers;

use App\Models\Wallet;
use App\Services\Transaction\TransactionNotificationService;
use App\Services\Transaction\CreateTransaction;


class WalletObserver
{

    protected $transactionService;

    public function __construct(CreateTransaction $transactionService)
    {
        $this->transactionService = $transactionService;
    }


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

                // Prepare transaction data
              //  $transactionData = $this->prepareTransactionData($wallet->user->id, $wallet->balance, 3,1, 'Balance added to wallet');

                // Create transaction and send notification
               // $transaction = $this->transactionService->createTransaction($transactionData);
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
