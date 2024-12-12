<?php
use App\Http\Controllers\Users\CollectorController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\EnsureSessionActive;


// auth:sanctum middle ware to insure user is logged in
// admin only middleware to ensure user is an admin
Route::middleware(['auth:sanctum', 'admin.only'])->group(function () {
    Route::get('/collectors', [CollectorController::class, 'index']); // get all the collectors in the system

});




// Route::get('/collectors', [CollectorController::class, 'index']);
