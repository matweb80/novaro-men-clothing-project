<?php

use Illuminate\Support\Facades\Route;
use Modules\Order\Http\Controllers\Admin\OrderController;

Route::resource('orders', OrderController::class);

Route::get('orders/{order}/payments', [OrderController::class, 'payments'])
    ->name('orders.payments');