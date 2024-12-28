<?php
use App\Http\Controllers\ProductsSystem\CategorySystem\MarketCategoryController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\EnsureSessionActive;


Route::middleware(['auth:sanctum',  'market.only'])->group(function () {
    Route::get('/market-categories', [MarketCategoryController::class, 'index']);

});
//Route::get('/global-categories', [GlobalCategoryController::class, 'index']);

Route::middleware(['auth:sanctum',  'market.only'])->group(function () {
    Route::post('/create-market-category', [MarketCategoryController::class, 'store']);

});

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/market-category/{id}', [MarketCategoryController::class, 'showById']);
});

Route::middleware(['auth:sanctum' , 'market.only'])->group(function () {
    Route::put('/update-market-category/{id}', [MarketCategoryController::class, 'update']);
});



// Route::middleware(['auth:sanctum'])->group(function () {
//     Route::delete('/user/delete', [UserController::class, 'destroy']);
// });

Route::middleware(['auth:sanctum'])->group(function () {
    Route::delete('/delete-market-category/{id}', [MarketCategoryController::class, 'destroy']);
});


