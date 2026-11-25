<?php

use Illuminate\Support\Facades\Route;
use Modules\Product\Http\Controllers\Api\ProductController;
use Modules\Product\Http\Controllers\Api\CategoryController;
use Modules\Product\Http\Controllers\Api\TagController;
use Modules\Product\Http\Controllers\Api\FilterController;

Route::get('/products', [ProductController::class, 'index']);
Route::get('/special-products', [ProductController::class, 'specialProducts']);
Route::get('/products/{slug}', [ProductController::class, 'show']);

Route::get('/filters', [FilterController::class, 'index']);

Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{slug}', [CategoryController::class, 'showProducts']);

Route::get('/tags/{slug}', [TagController::class, 'showProducts']);