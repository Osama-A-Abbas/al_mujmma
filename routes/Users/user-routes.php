<?php
use App\Http\Controllers\Users\UserController;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\EnsureSessionActive;


Route::middleware(['auth:sanctum',  'admin.only'])->group(function () {
    Route::get('/users', [UserController::class, 'index']);

});

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/user', [UserController::class, 'show']);
});

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/user/{id}', [UserController::class, 'showById']);
});

Route::middleware(['auth:sanctum'])->group(function () {
    Route::put('/user/update', [UserController::class, 'update']);

});



// Route::middleware(['auth:sanctum'])->group(function () {
//     Route::delete('/user/delete', [UserController::class, 'destroy']);
// });

Route::middleware(['auth:sanctum'])->group(function () {
    Route::delete('/user/delete/{id}', [UserController::class, 'destroy']);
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


///////////////////
// Route::middleware(['auth:sanctum'])->group(function () {
//     Route::delete('users/{id}', function ($id) {

//     });('/user/delete/{id}', [UserController::class, 'destroy']);

// });
//////////////////

// Route::middleware(['auth:sanctum'])->group(function () {
//     Route::delete('/user/delete/{id}', [UserController::class, 'destroy']);
// });
