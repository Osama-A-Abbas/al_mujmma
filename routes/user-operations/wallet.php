<?php

use App\Http\Controllers\WalletController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {

    // Add balance to the user's wallet  
    Route::put('/wallets/add-balance', [WalletController::class, 'addBalance']);

});

// List all wallets  
Route::get('/wallets', [WalletController::class, 'index']);

// Show a wallet by its ID  
Route::get('/wallets/{walletId}', [WalletController::class, 'show']);

