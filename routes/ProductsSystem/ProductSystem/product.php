<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductsSystem\ProductSystem\ProductController;


// Public routes
Route::get('/products', [ProductController::class, 'index']);
Route::get('/product/{product_id}', [ProductController::class, 'show']);


// Middleware protected routes
Route::middleware(['auth:sanctum', 'market.and.admin.only'])->group(function () {
    Route::post('/product', [ProductController::class, 'store']);
    Route::put('/product/{product_id}', [ProductController::class, 'update']);
    Route::delete('/product/{product_id}', [ProductController::class, 'destroy']);
});


