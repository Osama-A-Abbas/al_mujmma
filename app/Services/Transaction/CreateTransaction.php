<?php

namespace App\Services\Transaction;

use App\Models\Transaction;
use Illuminate\Support\Facades\Log;

class CreateTransaction
{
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
}
