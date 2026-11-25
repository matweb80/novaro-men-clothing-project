<?php

use Illuminate\Support\Facades\Route;
use Modules\Settings\Http\Controllers\Admin\SettingController;

Route::get('settings', [SettingController::class, 'index'])
    ->name('settings.index');

Route::put('settings', [SettingController::class, 'update'])
    ->name('settings.update');
