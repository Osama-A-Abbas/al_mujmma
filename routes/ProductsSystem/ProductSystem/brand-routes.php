<?php
use App\Http\Controllers\ProductsSystem\ProductSystem\BrandController;

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\EnsureSessionActive;


// Route::middleware(['auth:sanctum',  'admin.only'])->group(function () {
//     Route::get('/global-categories', [GlobalCategoryController::class, 'index']);

// });
Route::get('/brands', [BrandController::class, 'index']);

// Route::middleware(['auth:sanctum',  'market.only'])->group(function () {
//     Route::post('/create-brand', [BrandController::class, 'store']);
// });
Route::post('/create-brand', [BrandController::class, 'store']);

// Route::middleware(['auth:sanctum'])->group(function () {
//     Route::get('/global-category/{id}', [GlobalCategoryController::class, 'showById']);
// });
Route::get('/brand', [BrandController::class, 'show']);

// Route::middleware(['auth:sanctum' , 'market.only'])->group(function () {
//     Route::put('/update-brand/{id}', [BrandController::class, 'update']);
// });
Route::put('/update-brand/{id}', [BrandController::class, 'update']);



// Route::middleware(['auth:sanctum', 'market.only'])->group(function () {
//     Route::delete('/delete-brand/{id}', [BrandController::class, 'destroy']);
// });
Route::delete('/delete-brand/{id}', [BrandController::class, 'destroy']);



