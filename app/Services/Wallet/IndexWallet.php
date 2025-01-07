<?php

namespace App\Services\Wallet;

use App\Http\Resources\Wallet\WalletResource;
use App\Models\Wallet;
class IndexWallet
{
    public function getAllWallets()
    {
        $wallets = Wallet::paginate(10);

        return WalletResource::collection($wallets);
    }
}
