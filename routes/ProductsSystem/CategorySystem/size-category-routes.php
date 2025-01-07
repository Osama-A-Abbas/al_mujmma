<?php

use App\Http\Middleware\EnsureSessionActive;
use App\Http\Controllers\ProductsSystem\CategorySystem\SizeCategoryController;
use Illuminate\Support\Facades\Route;

// Size Category routes (RESTful conventions)

// Public routes
Route::get('/size-categories', [SizeCategoryController::class, 'index']); // Fetch all size categories
Route::get('/size-categories/{id}', [SizeCategoryController::class, 'show']); // Fetch a specific size category by ID

// Admin-protected routes
Route::middleware(['auth:sanctum', 'market.and.admin.only'])->group(function () {
    Route::post('/size-categories', [SizeCategoryController::class, 'store']); // Create a new size category
    Route::put('/size-categories/{id}', [SizeCategoryController::class, 'update']); // Update an existing size category
    Route::delete('/size-categories/{id}', [SizeCategoryController::class, 'destroy']); // Delete a size category
});
