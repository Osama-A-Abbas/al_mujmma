<?php

namespace App\Http\Controllers;

use App\Services\Wallet\IndexWallet;
use App\Services\Wallet\UpdateWallet;
use App\Services\Wallet\ShowWallet;
use App\Http\Requests\Wallet\WalletRequest;
use App\Http\Requests\Wallet\FilterWalletRequest;

class WalletController extends Controller
{
    protected $indexWallet;

    protected $showWallet;



    protected $updateWallet;


    public function __construct( 
    IndexWallet  $indexWallet,
    ShowWallet  $showWallet,
    UpdateWallet  $updateWallet,
    ){
        $this->indexWallet = $indexWallet;
        $this->showWallet = $showWallet;
        $this->updateWallet = $updateWallet;
    }

    /**
     * List all wallets.
     */
    public function index(FilterWalletRequest $request) 
    {
        try {
            // Get per_page value, with a default of 20
            $perPage = $request->input('per_page', 20);
    
            // Exclude 'per_page' from the filters
            $filters = collect($request->validated())->except('per_page')->toArray();
    
            // Call the service method to get filtered and paginated Wallets
            $response = $this->indexWallet->getAllWallets($filters, $perPage);
    
            // Return the response in JSON format
            return response()->json($response, 200);
        } catch (\RuntimeException $e) {
            // Handle database-related exceptions
            return response()->json(['message' => $e->getMessage()], $e->getCode());
        } catch (\Exception $e) {
            // Handle other unexpected exceptions
            return response()->json(['message' => 'An unexpected error occurred.'], 500);
        }
    }

    /**
     * Show a wallet by its ID.
     */
    public function showWallet(int $walletId)
    {
        return $this->showWallet->showWallet($walletId);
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

