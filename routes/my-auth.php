<?php
use App\Http\Controllers\MyAuth\AuthController;
use Illuminate\Support\Facades\Route;


Route::post('/register', [AuthController::class, 'store']);


Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

// Route::post('/verifyOtp', [AuthController::class, 'verifyOtp'])->middleware('throttle:verifyOtp'); // Apply the rate limiter here

Route::post('/verifyOtp', [AuthController::class, 'verifyOtp']); // Apply the rate limiter here

//Route::post('/upload', [UploadController::class, 'store'])->middleware('throttle:10,1');
// 10 requests per minute
