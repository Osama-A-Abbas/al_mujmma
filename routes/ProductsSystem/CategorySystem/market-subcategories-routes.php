<?php
use App\Http\Controllers\ProductsSystem\CategorySystem\MarketSubcategoryController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\EnsureSessionActive;


Route::middleware(['auth:sanctum',  'admin.only'])->group(function () {
    Route::get('/markets-subcategories', [MarketSubcategoryController::class, 'index']);

});
//Route::get('/global-categories', [GlobalCategoryController::class, 'index']);

Route::middleware(['auth:sanctum',  'market.only'])->group(function () {
    Route::post('/create-market-subcategory', [MarketSubcategoryController::class, 'store']);

});

// Route::middleware(['auth:sanctum'])->group(function () {
//     Route::get('/market-category/{id}', [MarketCategoryController::class, 'showById']);
// });

//by the subcategory id
Route::get('/market-subcategories/by-subcategory/{id}', [MarketSubcategoryController::class, 'showBySubcategoryId']);

//by the market id
Route::get('/market-subcategories/by-market/{id}', [MarketSubcategoryController::class, 'showByMarketId']);

//by market_category_id
Route::get('/market-subcategories/by-market-category/{id}', [MarketSubcategoryController::class, 'showByMarketCategoryId']);

//filter market e.g
//GET /subcategories/filter?market_id=1&subcategory_id=5
Route::get('/market-subcategories/filter', [MarketSubcategoryController::class, 'filter']);

//or try this
//GET /markets/1/subcategories
//Route::get('/markets/{market_id}/subcategories', [MarketSubcategoryController::class, 'filter']);

Route::middleware(['auth:sanctum',  'market.only'])->group(function () {
    Route::get('/show-auth-market-subcategories', [MarketSubcategoryController::class, 'showAuthMarketCategories']);

});
Route::middleware(['auth:sanctum' , 'market.only'])->group(function () {
    Route::put('/update-market-subcategory/{id}', [MarketSubcategoryController::class, 'update']);
});



// Route::middleware(['auth:sanctum'])->group(function () {
//     Route::delete('/user/delete', [UserController::class, 'destroy']);
// });

Route::middleware(['auth:sanctum', 'market.only'])->group(function () {
    Route::delete('/delete-market-subcategory/{id}', [MarketSubcategoryController::class, 'destroy']);
});

