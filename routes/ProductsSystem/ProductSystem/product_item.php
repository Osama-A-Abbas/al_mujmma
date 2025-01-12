<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductsSystem\ProductSystem\ProductItemController;

// Public routes
Route::get('/product-items', [ProductItemController::class, 'index']);
Route::get('/product-item/{product_item_id}', [ProductItemController::class, 'show']); //

// Admin & Market protected routes
Route::middleware(['auth:sanctum', 'market.and.admin.only'])->group(function () {
    Route::post('/product-item', [ProductItemController::class, 'store']);
    Route::put('/product-item/{product_item_id}', [ProductItemController::class, 'update']);
    Route::delete('/product-item/{product_item_id}', [ProductItemController::class, 'destroy']);
});
