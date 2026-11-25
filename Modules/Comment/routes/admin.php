
<?php

use Illuminate\Support\Facades\Route;
use Modules\Comment\Http\Controllers\Admin\CommentController;

Route::get('comments/unapproved', [CommentController::class, 'unapproved'])
    ->name('comments.unapproved');

Route::patch('comments/{comment}/approved', [CommentController::class, 'updateComment'])
    ->name('approved.comments.update');

Route::resource('comments', CommentController::class)
    ->only(['index', 'edit', 'update', 'destroy']);
