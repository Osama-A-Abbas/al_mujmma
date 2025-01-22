<?php
use App\Http\Controllers\OrderSystem\OrderForCollectorController;
use Illuminate\Support\Facades\Route;


// Product Category routes (RESTful conventions)

//
Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/orders-for-collector', [OrderForCollectorController::class, 'index']); // Fetch all product categories
    Route::get('/order-for-collector/{orderForCollector}', [OrderForCollectorController::class, 'show']); // Fetch a specific product category by ID
});

// Admin-protected routes
Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('/order-for-collector', [OrderForCollectorController::class, 'store']); // Create a new product category
    Route::put('/order-for-collector/{deliveryServiceProvider}', [OrderForCollectorController::class, 'update']); // Update an existing product category
    Route::delete('/order-for-collector/{deliveryServiceProvider}', [OrderForCollectorController::class, 'destroy']); // Delete a product category
});

