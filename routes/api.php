<?php

use App\Http\Controllers\ProductsSystem\GlobalCategoryController;
use App\Http\Controllers\RegisterUserController;
use Illuminate\Support\Facades\Route;

use Illuminate\Http\Request;

// Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
//     return $request->user();
// });

// Route::middleware(['auth:sanctum',  'admin.only'])->group(function () {
//     Route::get('/global-categories', [GlobalCategoryController::class, 'index']);

// });

//require __DIR__.'/auth.php';

Route::fallback(function () {
    return response()->json(['message' => 'API route not found.'], 404);
});


require __DIR__.'/my-auth.php';

// USERS
require __DIR__.'/Users/user.php';
require __DIR__.'/Users/collector.php';
require __DIR__.'/Users/market.php';


//CATEGORY SYSTEM ROUTES
require __DIR__.'/ProductsSystem/CategorySystem/product_category.php';
require __DIR__.'/ProductsSystem/CategorySystem/size_category.php';
require __DIR__.'/ProductsSystem/CategorySystem/size_option.php';

//PRODUCT SYSTEM ROUTES
require __DIR__.'/ProductsSystem/ProductSystem/brand.php';
require __DIR__.'/ProductsSystem/ProductSystem/product.php';
require __DIR__.'/ProductsSystem/ProductSystem/product_item.php';
require __DIR__.'/ProductsSystem/ProductSystem/product_image.php';
require __DIR__.'/ProductsSystem/ProductSystem/product_size_variation.php';

// SHOPPING CART SYSTEM
require __DIR__.'/ProductsSystem/ShoppingCartSystem/shopping_cart_item.php';
require __DIR__.'/ProductsSystem/ShoppingCartSystem/shopping_cart.php';

//Order System
require __DIR__.'/OrderSystem/delivery-service-provider.php';
require __DIR__.'/OrderSystem/order.php';
require __DIR__.'/OrderSystem/order-items.php';
require __DIR__.'/OrderSystem/order-for-collector.php';
require __DIR__.'/OrderSystem/delivery.php';



require __DIR__.'/user-operations/address.php';

require __DIR__.'/user-operations/transaction.php';

require __DIR__.'/user-operations/wallet.php';


