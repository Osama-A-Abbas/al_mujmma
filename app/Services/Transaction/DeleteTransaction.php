<?php

namespace App\Services\Transaction;

use App\Models\Transaction;

class DeleteTransaction
{
    public function deleteTransaction($id)
    {
        $transaction = Transaction::find($id);
        if ($transaction) {
            $transaction->delete();  // Delete the transaction
            return response()->json(['message' => 'Transaction deleted successfully'], 200);
        }
        return response()->json(['message' => 'Transaction not found'], 404);
    }
}
