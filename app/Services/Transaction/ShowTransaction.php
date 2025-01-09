<?php

namespace App\Services\Transaction;

use App\Models\Transaction;
use App\Http\Resources\Transaction\TransactionResource;

class ShowTransaction
{
    public function showTransaction($transaction_id)
    {
        try {
            $transaction = Transaction::findOrFail($transaction_id);

            return new TransactionResource($transaction);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Transaction not found.'], 404);
        }
    }
}
