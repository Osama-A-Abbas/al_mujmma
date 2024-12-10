<?php
use App\Http\Controllers\Users\UserController;
use App\Models\User;
use Illuminate\Support\Facades\Route;


Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/users', [UserController::class, 'index']);

});

//Route::get('/users', [UserController::class, 'index']);
