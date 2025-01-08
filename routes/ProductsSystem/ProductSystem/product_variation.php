<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductsSystem\ProductSystem\ProductVariationController;

// Public routes
Route::get('/product-variations', [ProductVariationController::class, 'index']);
Route::get('/product-variation/{product_variation_id}', [ProductVariationController::class, 'show']);

// Admin & Market protected routes
Route::middleware(['auth:sanctum', 'market.and.admin.only'])->group(function () {
    Route::post('/product-variation', [ProductVariationController::class, 'store']);
    Route::put('/product-variation/{product_variation_id}', [ProductVariationController::class, 'update']);
    Route::delete('/product-variation/{product_variation_id}', [ProductVariationController::class, 'destroy']);
});
