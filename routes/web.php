<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

// Redirect root to posts
Route::get('/', function () {
    return redirect()->route('posts.index');
});

// Blog post  routes
Route::get('/all', [PostController::class, 'index'])->name('posts.index');
Route::get('/create', [PostController::class, 'create'])->name('posts.create');
Route::get('/edit/{id}', [PostController::class, 'edit'])->name('posts.edit');
Route::post('/save', [PostController::class, 'save'])->name('posts.save');
Route::get('/delete/{id}', [PostController::class, 'destroy'])->name('posts.destroy');
