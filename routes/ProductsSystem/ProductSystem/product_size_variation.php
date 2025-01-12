<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductsSystem\ProductSystem\ProductSizeVariationController;

// Public routes
Route::get('/product-size-variations', [ProductSizeVariationController::class, 'index']);
Route::get('/product-size-variation/{product_size_variation_id}', [ProductSizeVariationController::class, 'show']);

// Admin & Market protected routes
Route::middleware(['auth:sanctum', 'market.and.admin.only'])->group(function () {
    Route::post('/product-size-variation', [ProductSizeVariationController::class, 'store']);
    Route::put('/product-size-variation/{product_size_variation_id}', [ProductSizeVariationController::class, 'update']);
    Route::delete('/product-size-variation/{product_size_variation_id}', [ProductSizeVariationController::class, 'destroy']);
});
