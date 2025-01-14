<?php

use App\Http\Controllers\PaymentMethodController;
use Illuminate\Support\Facades\Route;

Route::post('payment-methods', PaymentMethodController::class,  'store');
