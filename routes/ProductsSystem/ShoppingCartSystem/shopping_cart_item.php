<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShoppingCartSystem\ShoppingCartItemController;



// // Middleware protected routes
// Route::middleware(['auth:sanctum'])->group(function () {
//     Route::get('/shopping-cart-items', [ShoppingCartItemController::class, 'index']);
//     Route::post('/shopping-cart-items', [ShoppingCartItemController::class, 'store']);
//     Route::get('/shopping-cart-items/{shopping_cart_item_id}', [ShoppingCartItemController::class, 'show']);
//     Route::put('/shopping-cart-items/{shopping_cart_item_id}', [ShoppingCartItemController::class, 'update']);
//     Route::delete('/shopping-cart-items/{shopping_cart_item_id}', [ShoppingCartItemController::class, 'destroy']);
// });


Route::middleware(['auth:sanctum'])->group(function () {
    Route::prefix('shopping-carts/{shopping_cart_id}/items')->group(function () {
        Route::get('/', [ShoppingCartItemController::class, 'index'])->name('shopping_carts.items.index');
        Route::post('/', [ShoppingCartItemController::class, 'store'])->name('shopping_carts.items.store');
        Route::get('/{shopping_cart_item_id}', [ShoppingCartItemController::class, 'show'])->name('shopping_carts.items.show');
        Route::put('/{shopping_cart_item_id}', [ShoppingCartItemController::class, 'update'])->name('shopping_carts.items.update');
        Route::delete('/{shopping_cart_item_id}', [ShoppingCartItemController::class, 'destroy'])->name('shopping_carts.items.destroy');
    });
});
