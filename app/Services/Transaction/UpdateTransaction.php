<?php

namespace App\Services\Transaction;

use App\Models\Transaction;

class UpdateTransaction
{
    public function updateTransaction($request, $transactionId)
    {
        $transaction = Transaction::find($transactionId);
        if ($transaction) {
            $transaction->update($request->all());  // Update transaction details
            return $transaction;
        }
        return null;  // Return null if transaction not found
    }
}
