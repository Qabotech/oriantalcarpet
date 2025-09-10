<?php

use Illuminate\Support\Facades\Route;


use App\Http\Controllers\PaypalController;

Route::get('/paypal/orders', [PaypalController::class, 'fetchOrders']);