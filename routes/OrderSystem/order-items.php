<?php

use App\Http\Controllers\OrderSystem\OrderController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {

    // Create a new order
    // Route::post('order-items', [OrderController::class, 'store']);

    // Update a specific order
    Route::put('order-item{order_item_id}', [OrderController::class, 'update']);

    // Show orders
    Route::get('order-items', [OrderController::class, 'index']);

    // Show a specific order
    Route::get('order-item/{order_item_id}', [OrderController::class, 'show']);
    // Delete a specific order
    Route::delete('order/{orderId}', [OrderController::class, 'destroy']);
});

// Route::middleware(['auth:sanctum', 'admin.only'])->group(function () {

//     // Show a specific order
//     Route::get('order/{orderId}', [OrderController::class, 'show']);
//     // Delete a specific order
//     Route::delete('order/{orderId}', [OrderController::class, 'destroy']);

// });
