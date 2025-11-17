<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('dashboard', function () {
    $totalPosts = app(App\Http\Controllers\BybyPostController::class)->totalPosts();
    return view('pages.dashboard', compact('totalPosts'));
})->name('dashboard');

Route::get('settings', function () {
    return view('pages.settings');
})->name('settings');

Route::get('users', function () {
    return view('pages.users');
})->name('users');

Route::put('posts/store', [App\Http\Controllers\BybyPostController::class, 'store'])->name('posts.store');

Route::get('posts', [App\Http\Controllers\BybyPostController::class, 'index'])->name('posts.index');

Route::get('posts/edit/{id}', [App\Http\Controllers\BybyPostController::class, 'edit'])->name('posts.edit');

Route::put('posts/update/{id}', [App\Http\Controllers\BybyPostController::class, 'update'])->name('posts.update');

Route::delete('posts/destroy/{id}', [App\Http\Controllers\BybyPostController::class, 'destroy'])->name('posts.destroy');
