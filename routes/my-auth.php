<?php
use App\Http\Controllers\RegisterUserController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [RegisterUserController::class, 'register']);


//Route::post('/upload', [UploadController::class, 'store'])->middleware('throttle:10,1');
// 10 requests per minute
