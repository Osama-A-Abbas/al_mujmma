<?php

use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {

    // Create a new order
    Route::post('order', [OrderController::class, 'store']);

    // Update a specific order
    Route::put('order/{orderId}', [OrderController::class, 'update']);


});

Route::middleware(['auth:sanctum', 'admin.only'])->group(function () {

    // Delete a specific order
    Route::delete('order/{orderId}', [OrderController::class, 'destroy']);
});

// Show orders
Route::get('orders', [OrderController::class, 'index']); 

// Show a specific order
Route::get('order/{orderId}', [OrderController::class, 'show']);
