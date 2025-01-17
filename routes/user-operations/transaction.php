<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransactionController;


Route::middleware('auth:sanctum')->group(function () {
    // List all transactions
    Route::get('transactions', [TransactionController::class, 'index']);

    // Show a specific transaction by ID
    Route::get('transactions/{transactionId}', [TransactionController::class, 'show']);

});

Route::middleware(['auth:sanctum', 'admin.only'])->group(function () {
    // Update a specific transaction
    Route::put('transactions/{transactionId}', [TransactionController::class, 'update']);

    // Delete a specific transaction
    Route::delete('transactions/{transactionId}', [TransactionController::class, 'destroy']);

});