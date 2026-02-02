<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogHOAController;

Route::get('/', function () {
    return redirect('/blog');
});

// Rutas del blog
Route::get('/blog', [BlogHOAController::class, 'index'])->name('blog.index');
Route::get('/blog/{id}', [BlogHOAController::class, 'show'])->name('blog.show');
Route::get('/user/{userId}/posts', [BlogHOAController::class, 'userPosts'])->name('blog.user.posts');
