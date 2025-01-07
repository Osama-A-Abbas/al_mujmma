<?php

namespace App\Services\Transaction;

use App\Models\Transaction;
use App\Http\Resources\Transaction\TransactionResource;

class ShowTransactionById
{
    public function showTransactionById($id)
    {
        $transaction = Transaction::findOrFail($id);

        return new TransactionResource($transaction);
    }
}
