
<?php

use Illuminate\Support\Facades\Route;
use Modules\Contact\Http\Controllers\Admin\ContactMessageController;

Route::get('/messages', [ContactMessageController::class, 'index'])
    ->name('messages.index');

Route::get('/messages/{id}', [ContactMessageController::class, 'show'])
    ->name('messages.show');

Route::post('/messages/{id}/reply', [ContactMessageController::class, 'reply'])
    ->name('messages.reply');
