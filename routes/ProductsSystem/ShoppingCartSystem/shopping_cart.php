<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShoppingCartSystem\ShoppingCartItemController;



// Middleware protected routes
Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/shopping-cart', [ShoppingCartItemController::class, 'index']);
    Route::post('/shopping-cart', [ShoppingCartItemController::class, 'store']);
    Route::get('/shopping-cart/{shopping_cart_id}', [ShoppingCartItemController::class, 'show']);
    Route::put('/shopping-cart/{shopping_cart_id}', [ShoppingCartItemController::class, 'update']);
    Route::delete('/shopping-cart/{shopping_cart_id}', [ShoppingCartItemController::class, 'destroy']);
});
