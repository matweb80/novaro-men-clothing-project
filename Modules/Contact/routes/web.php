<?php

use Illuminate\Support\Facades\Route;
use Modules\Contact\Http\Controllers\Frontend\ContactMessageController;

Route::get('/contact-us', [ContactMessageController::class, 'create'])
    ->name('contact.us.create');
