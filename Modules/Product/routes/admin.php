<?php

use Illuminate\Support\Facades\Route;
use Modules\Product\Http\Controllers\Admin\ProductController;
use Modules\Product\Http\Controllers\Admin\ProductGalleryController;
use Modules\Product\Http\Controllers\Admin\BadgeController;
use Modules\Product\Http\Controllers\Admin\CategoryController;
use Modules\Product\Http\Controllers\Admin\AttributeController;
use Modules\Product\Http\Controllers\Admin\AttributeValueController;
use Modules\Product\Http\Controllers\Admin\TagController;

Route::resource('products', ProductController::class)->except(['show']);
Route::resource('products.gallery', ProductGalleryController::class);

Route::resource('badges', BadgeController::class)->except(['show']);

Route::resource('categories', CategoryController::class);
Route::get('categories/{category}/createChild', [CategoryController::class, 'createChild'])
    ->name('categories.create.child');
Route::post('categories/{category}/createChild', [CategoryController::class, 'storeChild'])
    ->name('categories.store.child');

Route::post('attribute/values', [AttributeController::class, 'getValues'])
    ->name('attribute.values');

Route::resource('attributes', AttributeController::class);
Route::resource('attributes.attribute-values', AttributeValueController::class);

Route::resource('tags', TagController::class);