<?php

use App\Http\Controllers\OrderSystem\OrderController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {

    // Create a new order
    Route::post('order', [OrderController::class, 'store']);

    // Update a specific order
    Route::put('order/{order_id}', [OrderController::class, 'update']);

    // Show orders
    Route::get('orders', [OrderController::class, 'index']);

        // Show a specific order
        Route::get('order/{order_id}', [OrderController::class, 'show']);
        // Delete a specific order
        Route::delete('order/{orderId}', [OrderController::class, 'destroy']);

});

// Route::middleware(['auth:sanctum', 'admin.only'])->group(function () {

//     // Show a specific order
//     Route::get('order/{orderId}', [OrderController::class, 'show']);
//     // Delete a specific order
//     Route::delete('order/{orderId}', [OrderController::class, 'destroy']);

// });
