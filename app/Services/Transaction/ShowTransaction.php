<?php

namespace App\Services\Transaction;

use App\Models\Transaction;
use App\Http\Resources\Transaction\TransactionResource;

class ShowTransaction
{
    public function showTransaction($transaction_id)
    {
        $user = auth()->user();
        try {
            if($user->isCustomer()){
                return Transaction::where('user_id', $user->id)
                                    ->where('id', $transaction_id)
                                    ->firstOrFail();
            } elseif ($user->isAdmin()) {
                $transaction = Transaction::findOrFail($transaction_id);
            } else {
                // Unauthorized role
                return response()->json(['message' => 'Unauthorized access.'], 403);
            }
            
            return new TransactionResource($transaction);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Transaction not found.'], 404);
        }
    }
}
