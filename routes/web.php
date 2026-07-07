<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/posts', [PostController::class, 'getPosts']);
Route::get('/posts/create', [PostController::class, 'createPost']);
Route::get('/posts/update', [PostController::class, 'updatePost']);
Route::get('/posts/delete', [PostController::class, 'deletePost']);
Route::get('/posts/restore', [PostController::class, 'restorePost']);
Route::get('/posts/firstOrCreate', [PostController::class, 'firstOrCreatePost']);
Route::get('/posts/updateOrCreate', [PostController::class, 'updateOrCreatePost']);
