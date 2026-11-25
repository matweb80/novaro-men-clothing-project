<?php

use Illuminate\Support\Facades\Route;
use Modules\Order\Http\Controllers\Api\Profile\OrderController;

Route::get('/orders/{order}/payment', [OrderController::class, 'payment'])
    ->name('profile.orders.payment');