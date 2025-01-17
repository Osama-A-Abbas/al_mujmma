<?php

namespace App\Services\Transaction;

use App\Models\Transaction;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class DeleteTransaction
{
    /**
     * Delete a transaction by ID.
     *
     * @param int $transaction_id
     * @return \Illuminate\Http\JsonResponse
     */
    public function deleteTransaction($transactionId)
    {
        $user = auth()->user();

        try {
            // Check if the user has the right permissions
            if (!$user->isAdmin()) {
                // Only admin can delete transactions; customers cannot delete transactions
                return response()->json(['message' => 'You do not have permission to perform this action.'], 403);
            }

            // Find the transaction by ID
            $transaction = Transaction::find($transactionId);

            if (!$transaction) {
                // If no transaction found, return an error response
                return response()->json(['message' => 'Transaction not found'], 404);
            }

            // Proceed to delete the transaction
            $transaction->delete();

            return response()->json(['message' => 'Transaction deleted successfully'], 200);

        } catch (\Exception $e) {
            // Handle unexpected errors gracefully
            return response()->json(['message' => 'An unexpected error occurred: ' . $e->getMessage()], 500);
        }
    }
}
