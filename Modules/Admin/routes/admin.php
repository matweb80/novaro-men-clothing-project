<?php

use Illuminate\Support\Facades\Route;
use Modules\Admin\App\Http\Controllers\Admin\DashboardController;
use Modules\Admin\App\Http\Controllers\Admin\PermissionController;
use Modules\Admin\App\Http\Controllers\Admin\RoleController;
use Modules\Admin\App\Http\Controllers\Admin\User\UserController;
use Modules\Admin\App\Http\Controllers\Admin\User\PermissionController as UserPermissionController;

Route::get('/', [DashboardController::class, 'index'])
    ->middleware('can:edit-user')
    ->name('dashboard');

Route::resource('users', UserController::class);

Route::get('/users/{user}/permissions', [UserPermissionController::class, 'create'])
    ->name('users.permissions')
    ->middleware('can:staff-user-permissions');

Route::post('/users/{user}/permissions', [UserPermissionController::class, 'store'])
    ->name('users.permissions.store')
    ->middleware('can:staff-user-permissions');

Route::resource('permissions', PermissionController::class);
Route::resource('roles', RoleController::class);