<?php

use App\Http\Controllers\Users\MarketController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\EnsureSessionActive;


// auth:sanctum middle ware to insure user is logged in
// admin only middleware to ensure user is an admin
Route::middleware(['auth:sanctum', 'admin.only'])->group(function () {
    Route::get('/markets', [MarketController::class, 'index']); // get all the collectors in the system

});


Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/market', [MarketController::class, 'show']); // get all the collectors in the system

});

Route::get('/market/{id}', [MarketController::class, 'showById']);
Route::get('/show-markets-public-info', [MarketController::class, 'showMarketsPublicInfo']);

Route::middleware(['auth:sanctum'])->group(function () {
    Route::put('/market/update', [MarketController::class, 'update']); // get all the collectors in the system

});

Route::middleware(['auth:sanctum'])->group(function () {
    Route::delete('/market/delete/{id}', [MarketController::class, 'destroy']);

});

// Route::get('/collectors', [CollectorController::class, 'index']);
