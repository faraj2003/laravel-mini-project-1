<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaymentController;

// Our POST endpoint
Route::post('/pay', [PaymentController::class, 'pay']);
