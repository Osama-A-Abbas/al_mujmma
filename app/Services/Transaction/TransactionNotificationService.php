<?php

namespace App\Services\Transaction;

use App\Http\Requests\Transaction\TransactionRequest;
use App\Jobs\Transaction\SendTransactionEmail;
use App\Models\User;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Models\Status;
use Illuminate\Support\Facades\Notification;
use App\Notifications\TransactionNotification;
use Illuminate\Support\Facades\Log;

class TransactionNotificationService
{
    /** 
     * Set the transaction notification details (including transaction amount, type, etc.).
     *
     * @param Transaction $transaction
     * @return void
     */
    public function sendNotification(Transaction $transaction)
    {
        // Get the user related to the transaction
        $user = $transaction->user;
    
        // Send the email notification to the user
        $transaction->user->notify(new TransactionNotification($transaction));
    }
    

    /**
     * Generate and save the transaction details and dispatch email to the user.
     *
     * @param User $user
     * @param TransactionRequest $request
     * @return Transaction
     */
    public function setTransactionDetails(User $user, TransactionRequest $request): Transaction
    {
        // Create a new transaction
        $transaction = new Transaction();

        // Set the transaction details
        $transaction->user_id = $user->id;
        $transaction->amount = $request->amount;
        $transaction->status_id = 1;  // Default status, can be changed based on business logic
        $transaction->payment_method_id = $request->payment_method_id;
        $transaction->transaction_date = now();  // You can set this to a specific date if needed
        $transaction->description = $request->description;

        // Save the transaction to the database
        $transaction->save();

        return $transaction;
    }
    public function saveTransactionNotification(User $user, TransactionRequest $request): Transaction
    {
        // Set and save the transaction details
        $transaction = $this->setTransactionDetails($user, $request);
    
        // Dispatch email with transaction details
        SendTransactionEmail::dispatch($user, $transaction);
    
        return $transaction;
    }

    /**
     * Update the transaction status (e.g., completed, failed, etc.).
     *
     * @param string $transactionId
     * @param string $status
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateTransactionStatus(string $transactionId, string $status)
    {
        // Fetch the transaction
        $transaction = Transaction::find($transactionId);

        // Return error if transaction is not found
        if (!$transaction) {
            return response()->json(['message' => 'Transaction not found'], 404);
        }

        // Find the status in the statuses table
        $transactionStatus = Status::where('status', $status)->first();

        // Return error if status is invalid
        if (!$transactionStatus) {
            return response()->json(['message' => 'Invalid status'], 400);
        }

        // Update the transaction's status and save
        $transaction->status_id = $transactionStatus->id;
        $transaction->save();

        // Dispatch the email notification job for the updated status
        SendTransactionEmail::dispatch($transaction->user, $transaction);

        // Log the update of the transaction status
        Log::info('Transaction status updated successfully:', ['transaction' => $transaction]);

        return response()->json([
            'message' => 'Transaction status updated successfully',
            'transaction' => $transaction,
        ]);
    }

    /**
     * Handle transaction verification and send success/failure response.
     *
     * @param TransactionRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function verifyTransaction(TransactionRequest $request)
    {
        try {
            // Find the transaction by its ID
            $transaction = Transaction::where('id', $request->transaction_id)->first();

            // Return error if transaction is not found
            if (!$transaction) {
                return response()->json(['message' => 'Transaction not found'], 404);
            }

            // Check if the transaction has already failed
            if ($transaction->status_id === 21) {
                return response()->json(['message' => 'Transaction failed'], 422);
            }

            // Update the transaction status to 'completed'
            $transaction->status_id = 20;
            $transaction->save();

            // Log the successful transaction verification
            Log::info('Transaction successfully verified:', ['transaction' => $transaction]);

            // Return success response
            return response()->json([
                'message' => 'Transaction successful',
                'transaction' => $transaction,
            ]);

        } catch (\Throwable $th) {
            // Log any errors for debugging
            Log::error('Error verifying transaction:', ['error' => $th->getMessage()]);

            // Return failure response in case of any errors
            return response()->json([
                'status' => false,
                'message' => $th->getMessage(),
            ], 500);
        }
    }
}
