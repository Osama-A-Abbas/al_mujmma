<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransactionController;

Route::middleware('auth:sanctum')->group(function () {
    // Show the authenticated user's transactions
    Route::get('transactions-auth', [TransactionController::class, 'showAuth']);    
});

Route::middleware('auth:sanctum')->group(function () {

    // Create a new transaction for the authenticated user
    Route::post('transaction', [TransactionController::class, 'store']);
});

Route::middleware('auth:sanctum')->group(function () {

    // List all transactions
    Route::get('transactions', [TransactionController::class, 'index']);
});

Route::middleware(['auth:sanctum', 'admin.only'])->group(function () {

    // Show a specific transaction by ID
    Route::get('transactions/{id}', [TransactionController::class, 'showTransactionsById']);

    // Update a specific transaction
    Route::put('transactions/{transactionId}', [TransactionController::class, 'update']);

    // Delete a specific transaction
    Route::delete('transactions/{id}', [TransactionController::class, 'destroy']);
});