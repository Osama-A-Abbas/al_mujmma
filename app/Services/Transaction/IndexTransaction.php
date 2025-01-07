<?php

namespace App\Services\Transaction;

use App\Models\Transaction;
use App\Http\Resources\Transaction\TransactionResource;

class IndexTransaction
{
    public function getAllTransactions()
    {
        $transactions = Transaction::paginate(10);

        return TransactionResource::collection($transactions);
    }
}
