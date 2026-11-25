<?php

use Illuminate\Support\Facades\Route;
use Modules\Checkout\Http\Controllers\AddressController;
use Modules\Checkout\Http\Controllers\CheckoutController;
use Modules\Checkout\Http\Controllers\PaymentController;

Route::middleware('auth')->group(function () {
    Route::get('payment/callback', [PaymentController::class, 'callback'])->name('payment.callback');
    Route::post('/payment', [PaymentController::class, 'payment'])->name('cart.payment');
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::get('/checkout/address', [AddressController::class, 'show']);
    Route::post('/checkout/address', [AddressController::class, 'store']);
});
