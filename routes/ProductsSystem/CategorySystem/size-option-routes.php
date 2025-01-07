<?php
use App\Http\Controllers\ProductsSystem\CategorySystem\SizeOptionController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\EnsureSessionActive;


// Product Category routes (RESTful conventions)

// Public routes
Route::get('/size-options', [SizeOptionController::class, 'index']); // Fetch all size options
Route::get('/size-options/{id}', [SizeOptionController::class, 'show']); // Fetch a specific size option by ID

// Admin-protected routes
Route::middleware(['auth:sanctum', 'market.and.admin.only'])->group(function () {
    Route::post('/size-options', [SizeOptionController::class, 'store']); // Create a new size option
    Route::put('/size-options/{id}', [SizeOptionController::class, 'update']); // Update an existing size option
    Route::delete('/size-options/{id}', [SizeOptionController::class, 'destroy']); // Delete a size option
});
