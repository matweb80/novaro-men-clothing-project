
<?php

use Illuminate\Support\Facades\Route;
use Modules\Contact\Http\Controllers\Api\ContactMessageController;

Route::post('/contact-us', [ContactMessageController::class, 'store']);
