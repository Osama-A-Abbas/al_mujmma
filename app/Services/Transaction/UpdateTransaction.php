<?php

namespace App\Services\Transaction;

use App\Models\Transaction;
use App\Http\Resources\Transaction\TransactionResource;
use App\Http\Requests\Transaction\TransactionRequest;

class UpdateTransaction
{
    public function updateTransaction(TransactionRequest $request, $transactionId)
    {
        $user = auth()->user();

        if(!$user->IsAdmin()){
            return response()->json([
                'message' => 'You do not have permission to perform this action.'
            ], 403);
        }
        $transaction = Transaction::find($transactionId);
        if ($transaction) {
            $transaction->update($request->all());
            return response()->json([
                'message' => 'Transaction updated successfully.',
                'transaction' => new TransactionResource($transaction)
            ], 200);
        }

        return response()->json([
            'message' => 'Transaction not found.'
        ], 404);
    }
}
