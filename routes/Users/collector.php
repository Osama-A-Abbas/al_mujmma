<?php

use App\Http\Controllers\Users\MarketController;
use App\Http\Controllers\Users\CollectorController;
use Illuminate\Support\Facades\Route;

// auth:sanctum middleware to ensure user is logged in
// admin.only middleware to ensure user is an admin

Route::middleware(['auth:sanctum'])->group(function () {
    // Delete market by ID
    Route::put('/collectors/{id}', [CollectorController::class, 'update']); // Update collector by ID
});

Route::middleware(['auth:sanctum', 'market.or.admin.only'])->group(function () {
    // Delete market by ID
    Route::get('/collectors', [CollectorController::class, 'index']); // List all collectors
});

Route::middleware(['auth:sanctum', 'admin.or.collector'])->group(function () {
    // Delete market by ID
    Route::delete('/collectors/{id}', [CollectorController::class, 'destroy']); // Delete collector by ID
    Route::get('/collectors/{id}', [CollectorController::class, 'show']); // Get collector by ID

});

Route::middleware(['auth:sanctum', 'admin.or.collector.or.market'])->group(function () {
    // Delete market by ID
    Route::get('/collectors/{id}', [CollectorController::class, 'show']); // Get collector by ID
});
