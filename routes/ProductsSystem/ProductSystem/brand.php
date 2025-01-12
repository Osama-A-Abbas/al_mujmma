<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductsSystem\ProductSystem\BrandController;



// Public routes
Route::get('/brands', [BrandController::class, 'index']);
Route::get('/brand/{brand_id}', [BrandController::class, 'show']);

// Admin & Market protected routes
Route::middleware(['auth:sanctum', 'market.and.admin.only'])->group(function () {
    Route::post('/brand', [BrandController::class, 'store']);
    Route::put('/brand/{brand_id}', [BrandController::class, 'update']);
    Route::delete('/brand/{brand_id}', [BrandController::class, 'destroy']);
});

