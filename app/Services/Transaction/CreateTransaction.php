<?php

namespace App\Services\Transaction;

use App\Models\Transaction;
use App\Http\Requests\Transaction\TransactionRequest;
use Illuminate\Support\Facades\Log;
use App\Http\Resources\Transaction\TransactionResource;
use Illuminate\Support\Facades\DB;

class CreateTransaction  
{
public function createTransaction(array $transactionData)
{
    $transaction = Transaction::create($transactionData);
    
    // Log the created transaction
    Log::info('Transaction created:', ['transaction' => $transaction]);

    // Return the created transaction as a resource
    return new TransactionResource($transaction);
}

}
