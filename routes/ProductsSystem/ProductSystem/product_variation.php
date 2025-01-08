<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductsSystem\ProductSystem\ProductSizeVariationController;

// Public routes
Route::get('/product-variations', [ProductSizeVariationController::class, 'index']);
Route::get('/product-variation/{product_variation_id}', [ProductSizeVariationController::class, 'show']);

// Admin & Market protected routes
Route::middleware(['auth:sanctum', 'market.and.admin.only'])->group(function () {
    Route::post('/product-variation', [ProductSizeVariationController::class, 'store']);
    Route::put('/product-variation/{product_variation_id}', [ProductSizeVariationController::class, 'update']);
    Route::delete('/product-variation/{product_variation_id}', [ProductSizeVariationController::class, 'destroy']);
});
