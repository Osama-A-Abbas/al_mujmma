<?php

use App\Http\Controllers\Users\MarketController;
use App\Http\Controllers\Users\CollectorController;
use Illuminate\Support\Facades\Route;

// auth:sanctum middleware to ensure user is logged in
// admin.only middleware to ensure user is an admin

Route::get('/markets', [MarketController::class, 'index']); // List all markets
Route::get('/markets/{id}', [MarketController::class, 'show']); // Get market by ID

Route::middleware(['auth:sanctum', 'market.and.admin.only'])->group(function () {
    Route::put('/markets/{id}', [MarketController::class, 'update']); // Update market by ID
    Route::delete('/markets/{id}', [MarketController::class, 'destroy']); // Delete market by ID
});

Route::get('/markets/public', [MarketController::class, 'showMarketsPublicInfo']); // Public market info
