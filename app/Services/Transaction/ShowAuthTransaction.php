<?php

namespace App\Services\Transaction;

use Illuminate\Support\Facades\Auth;
use App\Models\Transaction;
use App\Http\Resources\Transaction\TransactionResource;
class ShowAuthTransaction
{
    public function showTransactions()
    {
        $user = auth()->user();  // Get the authenticated user

        // Retrieve transactions for this user
        $transactions = $user->transaction()->get(); 
        
        if ($transactions->isEmpty()) {
            return response()->json(['message' => 'transactions not found'], 404);
        }
        // Return the transactions as a resource collection
        return TransactionResource::collection($transactions);
    }
}
