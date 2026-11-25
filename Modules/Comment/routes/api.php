
<?php

use Illuminate\Support\Facades\Route;
use Modules\Comment\Http\Controllers\Api\CommentController;

Route::post('/comments', [CommentController::class, 'store']);
