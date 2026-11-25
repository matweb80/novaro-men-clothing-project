<?php

use Illuminate\Support\Facades\Route;

Route::prefix('discount')->group(function(){
    Route::post('check','Api\DiscountController@check')->name('cart.discount.check');
    Route::delete('delete','Api\DiscountController@destroy')->name('cart.discount.delete');
});
