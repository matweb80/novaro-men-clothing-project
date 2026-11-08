<?php

use Illuminate\Support\Facades\Route;
use Modules\Cart\Http\Controllers\Frontend\CartController;

Route::get('/cart', [CartController::class, 'cart'])->name('cart');
