<?php
use App\Http\Controllers\OrderSystem\DeliveryServiceProviderController;
use Illuminate\Support\Facades\Route;


// Product Category routes (RESTful conventions)

// Public routes
Route::get('/delivery-service-providers', [DeliveryServiceProviderController::class, 'index']); // Fetch all product categories
Route::get('/delivery-service-providers/{deliveryServiceProvider}', [DeliveryServiceProviderController::class, 'show']); // Fetch a specific product category by ID

// Admin-protected routes
Route::middleware(['auth:sanctum', 'admin.only'])->group(function () {
    Route::post('/delivery-service-providers', [DeliveryServiceProviderController::class, 'store']); // Create a new product category
    Route::put('/delivery-service-providers/{deliveryServiceProvider}', [DeliveryServiceProviderController::class, 'update']); // Update an existing product category
    Route::delete('/delivery-service-providers/{deliveryServiceProvider}', [DeliveryServiceProviderController::class, 'destroy']); // Delete a product category
});

