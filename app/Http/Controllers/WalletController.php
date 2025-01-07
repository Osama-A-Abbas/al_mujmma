<?php

namespace App\Http\Controllers;

use App\Services\Wallet\IndexWallet;
use App\Services\Wallet\ShowAuth;
use App\Services\Wallet\UpdateWallet;
use App\Services\Wallet\ShowWalletById;
use App\Http\Requests\Wallet\WalletRequest;
class WalletController extends Controller
{
    protected $indexWallet;

    protected $showWallet;

    protected $showWalletById;


    protected $updateWallet;


    public function __construct( 
    IndexWallet  $indexWallet,
    ShowAuth  $showWallet,
    ShowWalletById  $showWalletById,
    UpdateWallet  $updateWallet,
    ){
        $this->indexWallet = $indexWallet;
        $this->showWallet = $showWallet;
        $this->showWalletById = $showWalletById;
        $this->updateWallet = $updateWallet;
    }

    /**
     * List all wallets.
     */
    public function index()
    {
        return $this->indexWallet->getAllWallets();
    }

    /**
     * Show the authenticated user's wallet.
     */
    public function showAuth()
    {
        return $this->showWallet->showWalletForUser();
 
    }

    /**
     * Show a wallet by its ID.
     */
    public function showWalletById(int $walletId)
    {
        return $this->showWalletById->showWalletById($walletId);
    }

    /**
     * Update the specified transaction in storage.
     */
    public function addBalance(WalletRequest $request)
    {
        return $this->updateWallet->addBalance($request);
    }

    // public function purchaseWithWallet(WalletRequest $request)
    // {
    //     return $this->updateWallet->purchaseWithWallet($request);
    // }
}

