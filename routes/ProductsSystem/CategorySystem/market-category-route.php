<?php
use App\Http\Controllers\ProductsSystem\CategorySystem\MarketCategoryController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\EnsureSessionActive;


Route::middleware(['auth:sanctum',  'admin.only'])->group(function () {
    Route::get('/markets-categories', [MarketCategoryController::class, 'index']);

});
//Route::get('/global-categories', [GlobalCategoryController::class, 'index']);

Route::middleware(['auth:sanctum',  'market.only'])->group(function () {
    Route::post('/create-market-category', [MarketCategoryController::class, 'store']);

});

// Route::middleware(['auth:sanctum'])->group(function () {
//     Route::get('/market-category/{id}', [MarketCategoryController::class, 'showById']);
// });
Route::get('/market-category/{id}', [MarketCategoryController::class, 'showById']);

Route::get('/one-market-categories/{id}', [MarketCategoryController::class, 'showByMarketId']);

Route::middleware(['auth:sanctum',  'market.only'])->group(function () {
    Route::get('/show-auth-market-categories', [MarketCategoryController::class, 'showAuthMarketCategories']);

});
Route::middleware(['auth:sanctum' , 'market.only'])->group(function () {
    Route::put('/update-market-category/{id}', [MarketCategoryController::class, 'update']);
});



// Route::middleware(['auth:sanctum'])->group(function () {
//     Route::delete('/user/delete', [UserController::class, 'destroy']);
// });

Route::middleware(['auth:sanctum', 'market.only'])->group(function () {
    Route::delete('/delete-market-category/{id}', [MarketCategoryController::class, 'destroy']);
});

