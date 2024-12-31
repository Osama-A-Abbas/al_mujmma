<?php
use App\Http\Controllers\ProductsSystem\CategorySystem\GlobalCategoryController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\EnsureSessionActive;


// Route::middleware(['auth:sanctum',  'admin.only'])->group(function () {
//     Route::get('/global-categories', [GlobalCategoryController::class, 'index']);

// });
Route::get('/global-categories', [GlobalCategoryController::class, 'index']);

Route::middleware(['auth:sanctum',  'admin.only'])->group(function () {
    Route::post('/create-global-category', [GlobalCategoryController::class, 'store']);

});

// Route::middleware(['auth:sanctum'])->group(function () {
//     Route::get('/global-category/{id}', [GlobalCategoryController::class, 'showById']);
// });
Route::get('/global-category/{id}', [GlobalCategoryController::class, 'showById']);

Route::middleware(['auth:sanctum' , 'admin.only'])->group(function () {
    Route::put('/update-global-category/{id}', [GlobalCategoryController::class, 'update']);
});



// Route::middleware(['auth:sanctum'])->group(function () {
//     Route::delete('/user/delete', [UserController::class, 'destroy']);
// });

Route::middleware(['auth:sanctum', 'admin.only'])->group(function () {
    Route::delete('/delete-global-category/{id}', [GlobalCategoryController::class, 'destroy']);
});


