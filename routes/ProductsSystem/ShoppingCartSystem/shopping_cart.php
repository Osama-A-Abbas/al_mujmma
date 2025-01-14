<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductsSystem\ShoppingCartSystem\ShoppingCartController;



// Middleware protected routes
Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/shopping-cart', [ShoppingCartController::class, 'index']);
    Route::post('/shopping-cart', [ShoppingCartController::class, 'store']);
    Route::get('/shopping-cart/{shopping_cart_id}', [ShoppingCartController::class, 'show']);
    Route::put('/shopping-cart/{shopping_cart_id}', [ShoppingCartController::class, 'update']);
    Route::delete('/shopping-cart/{shopping_cart_id}', [ShoppingCartController::class, 'destroy']);
});
