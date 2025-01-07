<?php

namespace App\Services\Wallet;

use App\Http\Resources\Wallet\WalletResource;
use App\Models\Wallet;
use App\Http\Requests\Wallet\WalletRequest;

class UpdateWallet
{
    public function addBalance(WalletRequest $request)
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

        return response()->json(new WalletResource($wallet), 200);
    }
}
