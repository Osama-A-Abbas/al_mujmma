<?php

namespace App\Services\Wallet;

use App\Http\Resources\Wallet\WalletResource;
use App\Models\Wallet;

class IndexWallet
{
    public function getAllWallets(array $filters, int $perPage = 10)
    {
        $user = auth()->user();

        // Start a query builder
        $query = Wallet::query();
        
        if ($user->user_type_id != 4) {
            $query->where('user_id', $user->id);
        }
        // Apply filters dynamically
        foreach ($filters as $key => $value) {
            if (isset($value)) {
                // For filtering by amount, apply a 'greater than or equal to' condition
                if ($key === 'amount') {
                    $query->where($key, '>=', $value);
                } elseif ($key === 'user_id') {
                    // Filter by user_id
                    $query->where($key, $value);
                } else {
                    // Apply any other filters directly
                    $query->where($key, $value);
                }
            }
        }

        // Paginate the results and return them as a collection of WalletResources
        $wallets = $query->paginate($perPage);

        return WalletResource::collection($wallets);
    }
}
