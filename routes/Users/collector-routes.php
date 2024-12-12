<?php
use App\Http\Controllers\Users\CollectorController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\EnsureSessionActive;


// Route::get('/collectors', [CollectorController::class, 'index']);

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/collectors', [CollectorController::class, 'index']);

});
