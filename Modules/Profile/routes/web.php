<?php

use Illuminate\Support\Facades\Route;
use Modules\Profile\Http\Controllers\Api\EditAccountController;
use Modules\Profile\Http\Controllers\Api\TokenAuthController;
use Modules\Profile\Http\Controllers\Api\TwoFactorAuthController;
use Modules\Profile\Http\Controllers\Api\UserDataController;
use Modules\Profile\Http\Controllers\ProfileController;

// Profile Routes
Route::prefix('profile')->middleware('auth')->group(function () {
    Route::get('/{any?}', [ProfileController::class, 'index'])->where('any', '.*');
});

// Profile APIs
Route::get('/user', [UserDataController::class, 'user']);

Route::post('/twofactor', [TwoFactorAuthController::class, 'postManageTwoFactor']);

Route::post('/twofactor/phone', [TokenAuthController::class, 'postPhoneVerify']);

Route::get('/orders/{order}', [UserDataController::class, 'showDetails'])->name('profile.orders.detail');

Route::post('/edit-account', [EditAccountController::class, 'updateUserDetails']);
