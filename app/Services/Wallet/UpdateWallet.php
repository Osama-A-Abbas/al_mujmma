<?php

namespace App\Services\Wallet;

use App\Http\Resources\Wallet\WalletResource;
use App\Models\Wallet;
use App\Http\Requests\Wallet\WalletRequest;
use App\Services\Transaction\CreateTransaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use App\Notifications\TransactionNotification;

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
        $user = auth()->user();
        $wallet = Wallet::where('user_id', $user->id)->first();

        if (!$wallet) {
            return response()->json(['error' => 'Wallet not found'], 404);
        }

        $amountToAdd = $request->input('amount');
        if (!$amountToAdd || $amountToAdd <= 0) {
            return response()->json(['error' => 'Invalid amount'], 400);
        }

        $wallet->balance += $amountToAdd;
        $wallet->save();

        $transactionData = [
            'user_id' => $user->id,
            'transaction_type_id' => 1,
            'status_id' => 20, // $request->status_id
            'amount' => $amountToAdd,
            'description' => 'Balance added to wallet',
            'payment_method_id' => $request->payment_method_id,
        ];

        try {
            $transaction = $this->transactionService->createTransaction($transactionData);

            // Add transaction ID to notification data
            $transactionData['transaction_id'] = $transaction->id;

            // Send notification
            try {
                $user->notify(new TransactionNotification($transactionData));
            } catch (\Exception $e) {
                Log::error('Notification failed: ' . $e->getMessage());
            }

        } catch (\Exception $e) {
            $wallet->balance -= $amountToAdd;
            $wallet->save();

            Log::error('Transaction creation failed: ' . $e->getMessage());

            return response()->json(['error' => 'Transaction could not be created'], 500);
        }

        return response()->json(new WalletResource($wallet), 200);
    }
}
