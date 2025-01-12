<?php

namespace App\Services\Transaction;

use App\Models\Transaction;
use Illuminate\Support\Facades\Log;
use App\Http\Resources\Transaction\TransactionResource;

class CreateTransaction
{
    protected $notificationService;

    public function __construct(TransactionNotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Create a new transaction in the database.
     *
     * @param array $transactionData
     * @return Transaction
     */
    public function createTransaction(array $transactionData): Transaction
    {
        // Create and return the transaction
        $transaction = Transaction::create($transactionData);

        // Log the transaction creation
        Log::info('Transaction created:', ['transaction' => $transaction]);

        return $transaction;
    }

    /**
     * Send a notification for a transaction and return its resource.
     *
     * @param Transaction $transaction
     * @return TransactionResource
     */
    public function notifyAndFormatTransaction(Transaction $transaction): TransactionResource
    {
        // Send notification
        $this->notificationService->sendNotification($transaction);

        // Return the transaction as a resource
        return new TransactionResource($transaction);
    }
}
