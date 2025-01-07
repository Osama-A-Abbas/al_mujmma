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

require __DIR__.'/Users/user-routes.php';

require __DIR__.'/Users/collector-routes.php';

require __DIR__.'/Users/market-routes.php';


//Product SYSTEM ROUTES
require __DIR__.'/ProductsSystem/product-category-route.php';
require __DIR__.'/ProductsSystem/size-category-routes.php';
require __DIR__.'/ProductsSystem/size-option-routes.php';


require __DIR__.'/ProductsSystem/CategorySystem/market-category-route.php';

require __DIR__.'/ProductsSystem/CategorySystem/market-subcategories-routes.php';

require __DIR__.'/ProductsSystem/ProductSystem/brand-routes.php';

require __DIR__.'/ProductsSystem/ProductSystem/product-routes.php';

require __DIR__.'/user-operations/address.php';
