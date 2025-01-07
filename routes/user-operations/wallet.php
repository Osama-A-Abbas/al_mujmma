<?php

use App\Http\Controllers\WalletController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {

    // Show the authenticated user's wallet  
    Route::get('/wallets/auth', [WalletController::class, 'showAuth']);

    // Add balance to the user's wallet  
    Route::put('/wallets/add-balance', [WalletController::class, 'addBalance']);

    // Deduct balance for a purchase  
    Route::put('/wallets/pay', [WalletController::class, 'purchaseWithWallet']);
});

Route::middleware(['auth:sanctum', 'admin.only'])->group(function () {
    // List all wallets  
    Route::get('/wallets', [WalletController::class, 'index']);

    // Show a wallet by its ID  
    Route::get('/wallets/{walletId}', [WalletController::class, 'showWalletById']);

});