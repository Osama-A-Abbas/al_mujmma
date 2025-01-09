<?php

use App\Http\Controllers\AddressController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    // Create a new address for the authenticated user
    // POST request to store a new address for the user
    Route::post('address', [AddressController::class, 'store']);

    // Update the authenticated user's address
    // PUT request to update an address by ID for the logged-in user
    Route::put('user/address/{id}', [AddressController::class, 'update']);

    // Delete an address of the authenticated user
    // DELETE request to delete an address by ID for the logged-in user
    Route::delete('user/address/{id}', [AddressController::class, 'destroy']);
});

Route::middleware('auth:sanctum')->group(function () {
    // Display the authenticated user's address
    // GET request to show the addresses for the logged-in user
    Route::get('addresses', [AddressController::class, 'showAuth']);

});

// Display a list of addresses for the authenticated user
// GET request to show all addresses for the logged-in user (with pagination if needed)
Route::get('addresses', [AddressController::class, 'index']);
Route::get('address/{id}', [AddressController::class, 'showById']);

Route::middleware(['auth:sanctum', 'admin.only'])->group(function () {

    // Display a specific address by ID for the authenticated user
    // GET request to show a specific address by ID for the logged-in user
    Route::get('user/address/{id}', [AddressController::class, 'showById']); // Admin or authenticated user can view the address

});