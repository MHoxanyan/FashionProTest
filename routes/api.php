<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::apiResource('comments', CommentController::class);
Route::apiResource('posts', PostController::class);

Route::get('comments/byUser/{user_id}', [CommentController::class, 'getByUser']);
Route::get('comments/byPost/{post_id}', [CommentController::class, 'getByPost']);
Route::get('posts/byUser/{user_id}', [PostController::class, 'getByUser']);
