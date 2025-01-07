<?php

namespace App\Services\Wallet;

use App\Models\Wallet;
use App\Http\Resources\Wallet\WalletResource;

class ShowAuth  
{
    public function showWalletForUser()
    {
        $user = auth()->user();

        $wallets = $user->wallet()->get();
    
        if ($wallets->isEmpty()) {
            return response()->json(['message' => 'Wallet not found'], 404);
        }
    
        return WalletResource::collection($wallets);
    }
}