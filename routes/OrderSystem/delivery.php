<?php

use App\Http\Controllers\OrderSystem\DeliveryController;
use Illuminate\Support\Facades\Route;


// Product Category routes (RESTful conventions)

//
// Route::middleware(['auth:sanctum'])->group(function () {
//     Route::get('/delivery', [DeliveryController::class, 'index']); // Fetch all product categories
//     Route::get('/delivery/{delivery}', [DeliveryController::class, 'show']); // Fetch a specific product category by ID
// });

// // Admin-protected routes
Route::middleware(['auth:sanctum', 'admin.only'])->group(function () {

    Route::delete('/delivery/{id}', [DeliveryController::class, 'destroy']); // Delete a product category
});

Route::post('/delivery', [DeliveryController::class, 'store']); // Create a new product category
Route::put('/delivery/{id}', [DeliveryController::class, 'update']); // Update an existing product category
Route::get('/deliveries', [DeliveryController::class, 'index']); // Fetch all product categories
Route::get('/delivery/{id}', [DeliveryController::class, 'show']); // Fetch a specific product category by ID
