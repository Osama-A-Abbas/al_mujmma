<?php

use App\Http\Controllers\RegisterUserController;
use Illuminate\Support\Facades\Route;

use Illuminate\Http\Request;

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});

//require __DIR__.'/auth.php';

require __DIR__.'/my-auth.php';

require __DIR__.'/Users/user-routes.php';

require __DIR__.'/Users/collector-routes.php';

require __DIR__.'/Users/market-routes.php';
