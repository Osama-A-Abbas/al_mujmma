<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransactionController;


Route::middleware('auth:sanctum')->group(function () {

    // Create a new transaction for the authenticated user
    Route::post('transaction', [TransactionController::class, 'store']);
    // List all transactions
    Route::get('transactions', [TransactionController::class, 'index']);

});

Route::middleware(['auth:sanctum', 'admin.only'])->group(function () {

    // Update a specific transaction
    Route::put('transactions/{transactionId}', [TransactionController::class, 'update']);

    // Delete a specific transaction
    Route::delete('transactions/{id}', [TransactionController::class, 'destroy']);
    // Show a specific transaction by ID
    Route::get('transactions/{id}', [TransactionController::class, 'show']);

});