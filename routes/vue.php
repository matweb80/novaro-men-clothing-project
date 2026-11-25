<?php

use Illuminate\Support\Facades\Route;

// translations
Route::get('translations/{locale}', 'TranslationController@index');

// search
Route::get('search/all', 'SearchController@index');

