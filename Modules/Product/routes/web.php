<?php

use Illuminate\Support\Facades\Route;
use Modules\Product\Http\Controllers\Frontend\ProductController;
use Modules\Product\Http\Controllers\Frontend\CategoryController;
use Modules\Product\Http\Controllers\Frontend\TagController;

Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{product}', [ProductController::class, 'single']);

Route::get('categories/{category}', [CategoryController::class, 'showProducts'])
    ->name('categories.show.products');

Route::get('tags/{tag}', [TagController::class, 'showProducts'])
    ->name('tags.show.products');
