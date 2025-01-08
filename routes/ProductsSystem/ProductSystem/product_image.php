<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductsSystem\ProductSystem\ProductImageController;

// Public routes
Route::get('/product-images', [ProductImageController::class, 'index']);
Route::get('/product-image/{product_images_id}', [ProductImageController::class, 'show']);

// Admin & Market protected routes
Route::middleware(['auth:sanctum', 'market.and.admin.only'])->group(function () {
    Route::post('/product-image', [ProductImageController::class, 'store']);
    Route::put('/product-image/{product_images_id}', [ProductImageController::class, 'update']);
    Route::delete('/product-image/{product_images_id}', [ProductImageController::class, 'destroy']);
});
