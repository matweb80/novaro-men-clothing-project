<?php

use Illuminate\Support\Facades\Route;

Route::get('/', 'App\Http\Controllers\WelcomeController@welcome')->name('home');

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home.page');


