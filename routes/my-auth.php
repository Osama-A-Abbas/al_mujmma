<?php
use App\Http\Controllers\MyAuth\RegisterController;
use Illuminate\Support\Facades\Route;


Route::post('/register', [RegisterController::class, 'store']);

//Route::post('/upload', [UploadController::class, 'store'])->middleware('throttle:10,1');
// 10 requests per minute
