<?php

use Illuminate\Support\Facades\Route;
use Modules\Cart\Http\Controllers\Api\CartController;

Route::prefix('cart')->middleware('web')->group(function () {
    Route::get('/', [CartController::class, 'get']);
    Route::get('/product/{slug}', [CartController::class, 'getProduct']);
    Route::post('/add/{slug}', [CartController::class, 'addToCart'])->name('cart.add');
    Route::patch('/quantity/change/{slug}', [CartController::class, 'quantityChange']);
    Route::delete('/delete/{cart}', [CartController::class, 'deleteFromCart'])->name('cart.destroy');
});