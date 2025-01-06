<?php

namespace App\Http\Controllers;

use App\Services\Wallet\IndexWallet;
use App\Services\Wallet\CreateWallet;
use App\Services\Wallet\ShowWallet;
use App\Services\Wallet\DeleteWallet;
use App\Services\Wallet\UpdateWallet;


use Illuminate\Http\Request;

class WalletController extends Controller
{
    protected $indexWallet;
    protected $createWallet;

    protected $showWallet;

    protected $deleteWallet;

    protected $updateWallet;


    public function __construct( 
    IndexWallet  $indexWallet,
    CreateWallet  $createWallet,
    ShowWallet  $showWallet,
    DeleteWallet  $deleteWallet,
    UpdateWallet  $updateWallet,
    ){
        $this->indexWallet = $indexWallet;
        $this->createWallet = $createWallet;
        $this->showWallet = $showWallet;
        $this->deleteWallet = $deleteWallet;
        $this->updateWallet = $updateWallet;
    }

    public function show(Request $request)
    {
        $wallet = $this->walletService->showWallet($request->user()->id);
        return response()->json($wallet);
    }

    public function credit(Request $request)
    {
        return $this->credit->execute();

    }

    public function debit(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'description' => 'nullable|string',
        ]);

        $transaction = $this->walletService->debit($request->user()->wallet->id, $validated['amount'], $validated['description'] ?? null);

        return response()->json($transaction);
    }
}

