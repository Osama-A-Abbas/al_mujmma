<?php

namespace App\Services\Wallet;

use App\Http\Resources\Wallet\WalletResource;
use App\Models\Wallet;

class ShowWalletById
{
    public function showWalletById($walletId)
    {
        $wallets = Wallet::find($walletId);

        if (!$wallets) {
            return response()->json(['message' => 'Wallet not found'], 404);
        }
        // Return the found address wrapped in a JsonResponse using the resource
        return response()->json(new WalletResource($wallets));
    }

}
