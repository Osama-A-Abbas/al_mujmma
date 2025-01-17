<?php

namespace App\Services\Transaction;

use App\Models\Transaction;
use App\Http\Resources\Transaction\TransactionResource;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ShowTransaction
{
    /**
     * Show a transaction by ID.
     *
     * @param int $transactionId
     * @return TransactionResource|\Illuminate\Http\JsonResponse
     */
    public function showTransaction(int $transactionId)
    {
        $user = auth()->user();

        try {
            if ($user->isCustomer()) {
                // Fetch transaction for customer
                $transaction = Transaction::where('user_id', $user->id)
                                          ->where('id', $transactionId)
                                          ->firstOrFail();
            } elseif ($user->isAdmin()) {
                // Fetch any transaction for admin
                $transaction = Transaction::findOrFail($transactionId);
            } else {
                // Unauthorized role
                return response()->json(['message' => 'Unauthorized access.'], 401);
            }

            // Return the resource
            return new TransactionResource($transaction);

        } catch (ModelNotFoundException $e) {
            // Specific exception for not found
            return response()->json(['message' => 'Transaction not found.'], 404);
        }
    }
}
