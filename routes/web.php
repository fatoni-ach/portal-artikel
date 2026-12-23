<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

// https://haji.go.id/login

// Route::get('/posts', [PostController::class, 'index']);

Route::resource('posts', PostController::class);

// Route::get('/login', [LoginController::class, 'login']);

// Route::resource('posts', PostController::class);
