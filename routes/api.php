<?php

use App\Http\Controllers\RegisterUserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserAddressController;
use App\Http\Controllers\AddressController;


// These routes require authentication using Sanctum
// Route::middleware(['auth:sanctum'])->group(function () {
//     // Route::apiResource('addresses', AddressController::class); // CRUD routes for addresses

//     // // Consolidated UserAddressController routes
//     // Route::post('user-addresses/attach', [UserAddressController::class, 'attach']);
//     // Route::post('user-addresses/detach', [UserAddressController::class, 'detach']);
//     // Route::get('user-addresses/{userId}', [UserAddressController::class, 'userAddresses']);
// });

use Illuminate\Http\Request;

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});

require __DIR__.'/auth.php';

<<<<<<< HEAD
require __DIR__.'/my-auth.php';


=======
//Route::apiResource('addresses', controller: AddressController::class); // CRUD routes for addresses
Route::post('addresses/store',  action: [AddressController::class, 'store']); // CRUD routes for addresses
Route::get('addresses/show/{user_id}',  action: [AddressController::class, 'show']); // CRUD routes for addresses
Route::put('addresses/update/{user_id}/{id}',  action: [AddressController::class, 'update']); // CRUD routes for addresses
Route::delete('addresses/destroy/{user_id/{id}}',  action: [AddressController::class, 'destroy']); // CRUD routes for addresses


    // Consolidated UserAddressController routes
Route::post('user-addresses/attach', [UserAddressController::class, 'attach']);
Route::post('user-addresses/detach', [UserAddressController::class, 'detach']);
Route::get('user-addresses/{userId}', [UserAddressController::class, 'userAddresses']);
>>>>>>> ny0y
