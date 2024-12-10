<?php
use App\Http\Controllers\MyAuth\AuthController;
use Illuminate\Support\Facades\Route;


//Route::post('/register', [AuthController::class, 'store']); //rate limiter not applied
Route::post('/register', [AuthController::class, 'store'])->middleware('throttle:register'); // rate limiter applied


//Route::post('/login', [AuthController::class, 'login']); // rate limiter not applied
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login'); // rate limiter applied


Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');


//Route::post('/verifyOtp', [AuthController::class, 'verifyOtp']); // rate limiter not applied
Route::post('/verifyOtp', [AuthController::class, 'verifyOtp'])->middleware('throttle:verifyOtp'); // rate limiter applied


//Route::post('/upload', [UploadController::class, 'store'])->middleware('throttle:10,1');
// 10 requests per minute
