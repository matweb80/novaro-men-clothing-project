<?php

use Illuminate\Support\Facades\Route;
use Modules\Api\Http\Controllers\SearchController;
use Modules\Api\Http\Controllers\TranslationController;

// translations
Route::get('translations/{locale}', [TranslationController::class, 'index']);

// search
Route::get('search/all', [SearchController::class, 'index']);
