<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Nova\PrayerMatController;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\CustomerController;

// PrayerMat API Routes (Read-Only)
Route::get('/prayer-mats', [PrayerMatController::class, 'index']);
Route::get('prayer-mats/{id}', [PrayerMatController::class, 'show']); // Get a specific prayer mat


Route::post('login', [AuthController::class, 'login']);



Route::post('/register', [AuthController::class, 'register']);

Route::post('/login', [AuthController::class, 'login']);


Route::middleware('auth:sanctum')->group(function () {
    Route::get('/customer', [CustomerController::class, 'show']);
    Route::put('/customer', [CustomerController::class, 'update']);
});

use App\Http\Controllers\OrderController;

Route::post('/orders', [OrderController::class, 'store']);

use App\Http\Controllers\PaypalController;

Route::get('/paypal/orders', [PaypalController::class, 'fetchOrders']);