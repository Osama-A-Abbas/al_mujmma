<?php

namespace App\Services\Wallet;

use App\Http\Resources\Wallet\WalletResource;
use App\Models\Wallet;
use App\Http\Requests\Wallet\WalletRequest;
use App\Services\Transaction\CreateTransaction;
use Illuminate\Http\JsonResponse;
use App\Models\Transaction;
use Illuminate\Support\Facades\Log;

class UpdateWallet  
{    
    protected $transactionService;

    public function __construct(CreateTransaction $transactionService)
    {
        $this->transactionService = $transactionService;
    }

    /**
     * Add balance to the user's wallet.
     *
     * @param WalletRequest $request  
     * @return JsonResponse  
     */
    public function addBalance(WalletRequest $request): JsonResponse
    {
        // Get the authenticated user
        $user = auth()->user();
    
        // Find the user's wallet or fail if it doesn't exist
        $wallet = Wallet::where('user_id', $user->id)->first();
        if (!$wallet) {
            return response()->json(['error' => 'Wallet not found'], 404);
        }
    
        // Validate and add balance
        $amountToAdd = $request->input('amount');
        if (!$amountToAdd || $amountToAdd <= 0) {
            return response()->json(['error' => 'Invalid amount'], 400);
        }
    
        // Update the balance
        $wallet->balance += $amountToAdd;
        $wallet->save(); // Save changes
    
        // Prepare transaction data for logging
        $transactionData = [
            'user_id' => $user->id,
            'transaction_type_id' => 1,
            'status_id' => 20, // $request->status_id
            'amount' => $amountToAdd,
            'description' => 'Balance added to wallet',
            'payment_method_id' => $request->payment_method_id,
        ];
    
        try {
            // Pass validated data to transaction service
            $this->transactionService->createTransaction($transactionData);

        } catch (\Exception $e) {
            // Rollback the wallet balance update if the transaction creation fails
            $wallet->balance -= $amountToAdd;
            $wallet->save();
    
            Log::error('Transaction creation failed: ' . $e->getMessage());
    
            return response()->json(['error' => 'Transaction could not be created'], 500);
        }
    
        return response()->json(new WalletResource($wallet), 200);
    }
}    