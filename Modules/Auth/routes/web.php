<?php

use Illuminate\Support\Facades\Route;
use Illuminate\support\Facades\Auth;
use Modules\Auth\Http\Controllers\GithubAuthController;
use Modules\Auth\Http\Controllers\GoogleAuthController;
use Modules\Auth\Http\Controllers\LinkedinAuthController;

Route::post('/logout', function () {
    auth()->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return ['status' => 'ok'];
})->middleware('auth');

Route::namespace('Modules\Auth\Http\Controllers')->group(function () {
    Auth::routes(['verify' => true]);
});

Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('auth.google');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback']);

Route::get('/auth/github', [GithubAuthController::class, 'redirect'])->name('auth.github');
Route::get('/auth/github/callback', [GithubAuthController::class, 'callback']);

Route::get('/auth/linkedin', [LinkedinAuthController::class, 'redirect'])->name('auth.linkedin');
Route::get('/auth/linkedin/callback', [LinkedinAuthController::class, 'callback']);
