<?php
use App\Http\Controllers\ProductsSystem\ProductSystem\ProductController;

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\EnsureSessionActive;


// Route::middleware(['auth:sanctum',  'market.and.admin.only'])->group(function () {
//     Route::get('/global-categories', [GlobalCategoryController::class, 'index']);

// });
Route::get('/products', [ProductController::class, 'index']);

Route::middleware(['auth:sanctum', 'market.and.admin.only'])->group(function () {
    Route::post('/create-product', [ProductController::class, 'store']);
});

// Route::post('/create-product', [ProductController::class, 'store']);

// Route::middleware(['auth:sanctum'])->group(function () {
//     Route::get('/global-category/{id}', [GlobalCategoryController::class, 'showById']);
// });
Route::get('/product/{id}', [ProductController::class, 'show']);

// Route::middleware(['auth:sanctum' , 'market.and.admin.only'])->group(function () {
//     Route::put('/update-brand/{id}', [BrandController::class, 'update']);
// });
Route::put('/update-product/{id}', [ProductController::class, 'update']);



// Route::middleware(['auth:sanctum', 'market.and.admin.only'])->group(function () {
//     Route::delete('/delete-brand/{id}', [BrandController::class, 'destroy']);
// });
Route::delete('/delete-product/{id}', [ProductController::class, 'destroy']);



