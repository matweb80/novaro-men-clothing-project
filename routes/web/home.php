<?php

use Illuminate\Support\Facades\Route;

Route::get('/sitemap.xml', 'App\Http\Controllers\SitemapController@index');

Route::get('/', 'App\Http\Controllers\WelcomeController@welcome')->name('home');

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home.page');

Route::get('/about-us', 'App\Http\Controllers\AboutUsController@index')->name('about.us');

Route::get('/shipping-returns', 'App\Http\Controllers\ShippingReturnsController@index')->name('shipping.returns');
Route::get('/privacy-policy', 'App\Http\Controllers\PrivacyController@index')->name('privacy.policy');
Route::get('/terms', 'App\Http\Controllers\TermsController@index')->name('terms');
