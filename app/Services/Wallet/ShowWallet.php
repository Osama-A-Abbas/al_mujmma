<?php

namespace App\Services\Wallet;

use App\Http\Resources\Wallet\WalletResource;
use App\Models\Wallet;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ShowWallet
{
    public function showWallet($walletId)
    {
        $user = auth()->user();

        try {
            // Admin can access any wallet
            if ($user->isAdmin()) {
                $wallet = Wallet::findOrFail($walletId);
            } elseif ($user->isCustomer()) {
                // Customers can only access their own wallets
                $wallet = Wallet::where('user_id', $user->id)
                                ->where('id', $walletId)
                                ->firstOrFail();
            } else {
                // Unauthorized role
                return response()->json(['message' => 'Unauthorized access.'], 403);
            }

            // Return the wallet as a resource
            return new WalletResource($wallet);

        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Wallet not found.'], 404);
        } catch (\Exception $e) {
            // Generic error handling
            return response()->json(['message' => 'An unexpected error occurred.'], 500);
        }
    }
}
