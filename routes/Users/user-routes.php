<?php
use App\Http\Controllers\Users\UserController;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\EnsureSessionActive;


Route::middleware(['auth:sanctum',  'admin.only'])->group(function () {
    Route::get('/users', [UserController::class, 'index']);

});

Route::middleware(['auth:sanctum'])->group(function () {
    Route::patch('/user/update', [UserController::class, 'update']);

});


// Route::middleware(['auth:sanctum', 'session.active'])->group(function () {

//     Route::get('/users', [UserController::class, 'index']);
//     // Other routes that need both authentication and active session added here
// });

// Route::middleware(['session.active'])->group(function () {
//     Route::get('/users', function () {
//         return response()->json(['message' => 'User data']);
//     });
// });

// Route::get('/users', [UserController::class, 'index']);
