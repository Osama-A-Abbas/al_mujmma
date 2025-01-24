<?php

use App\Http\Controllers\General\StatusController;
use App\Http\Controllers\Users\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', 'admin.only'])->group(function () {
    Route::get('/users', [UserController::class, 'index']); // List all users
    Route::put('/admin/user-status/{id}', [UserController::class, 'updateUserStatus']); // Update user by ID
});

Route::middleware(['auth:sanctum', 'admin.or.owner'])->group(function () {
    Route::get('/users/{id}', [UserController::class, 'show']);  // Get current or specific user by ID
    Route::delete('/users/{id}', [UserController::class, 'destroy']); // Delete user by ID
    Route::put('/users/{id}', [UserController::class, 'update']); // Update user by ID
});

Route::middleware(['auth:sanctum', 'owner.only'])->group(function () {
    Route::put('/users/{id}', [UserController::class, 'update']); // Update user by ID
});



//user statuses

Route::get('/statuses', [StatusController::class, 'index']); // List all statuses
Route::get('/status/{id}', [StatusController::class, 'show']); // List all statuses
