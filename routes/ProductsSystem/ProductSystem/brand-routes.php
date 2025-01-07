<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductsSystem\ProductSystem\BrandController;



// Public routes
Route::get('/brands', [BrandController::class, 'index']);
Route::get('/brand/{id}', [BrandController::class, 'show']);

// Admin & Market protected routes
Route::middleware(['auth:sanctum', 'market.and.admin.only'])->group(function () {
    Route::post('/create-brand', [BrandController::class, 'store']);
    Route::put('/update-brand/{id}', [BrandController::class, 'update']);
    Route::delete('/delete-brand/{id}', [BrandController::class, 'destroy']);
});

