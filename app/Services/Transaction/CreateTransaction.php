<?php

namespace App\Services\Transaction;

use App\Models\Transaction;
use App\Http\Requests\Transaction\TransactionRequest;
use Illuminate\Support\Facades\Log;
use App\Http\Resources\Transaction\TransactionResource;
use Illuminate\Support\Facades\DB;

class CreateTransaction  
{
    public function createTransaction(TransactionRequest $request)
    {
        $user = auth()->user();  // Get the authenticated user

        // Prepare transaction data  
        $transactionData = array_merge($request->validated(), ['user_id' => $user->id]);

        // Use transaction to handle multiple database operations atomically  
        DB::transaction(function () use ($transactionData, &$transaction) {
            // Create the transaction in the database  
            $transaction = Transaction::create($transactionData);
        });

        // Log the created transaction  
        Log::info('Transaction created:', ['transaction' => $transaction]);

        // Return the created transaction as a resource  
        return new TransactionResource($transaction);
    }
}