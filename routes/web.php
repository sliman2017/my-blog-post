<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('dashboard', function () {
    $totalPosts = app(App\Http\Controllers\PostController::class)->totalPosts();
    return view('pages.dashboard', compact('totalPosts'));
})->name('dashboard');

Route::get('settings', function () {
    return view('pages.settings');
})->name('settings');

Route::put('posts/store', [App\Http\Controllers\PostController::class, 'store'])->name('posts.store');

Route::get('posts', [App\Http\Controllers\PostController::class, 'index'])->name('posts.index');

Route::get('posts/edit/{id}', [App\Http\Controllers\PostController::class, 'edit'])->name('posts.edit');

Route::put('posts/update/{id}', [App\Http\Controllers\PostController::class, 'update'])->name('posts.update');

Route::delete('posts/destroy/{id}', [App\Http\Controllers\PostController::class, 'destroy'])->name('posts.destroy');

Route::post('users/store',[App\Http\Controllers\UserController::class, 'store'])->name('user.store');

Route::get('users',[App\Http\Controllers\UserController::class, 'index'])->name('users.index');