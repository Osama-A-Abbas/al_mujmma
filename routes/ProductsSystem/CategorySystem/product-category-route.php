<?php
use App\Http\Controllers\ProductsSystem\CategorySystem\ProductCategoryController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\EnsureSessionActive;


// Product Category routes (RESTful conventions)

// Public routes
Route::get('/categories', [ProductCategoryController::class, 'index']); // Fetch all product categories
Route::get('/categories/{id}', [ProductCategoryController::class, 'show']); // Fetch a specific product category by ID

// Admin-protected routes
Route::middleware(['auth:sanctum', 'market.and.admin.only'])->group(function () {
    Route::post('/categories', [ProductCategoryController::class, 'store']); // Create a new product category
    Route::put('/categories/{id}', [ProductCategoryController::class, 'update']); // Update an existing product category
    Route::delete('/categories/{id}', [ProductCategoryController::class, 'destroy']); // Delete a product category
});

