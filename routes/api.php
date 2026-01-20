<?php

use App\Http\Controllers\ApiPostController;
use App\Http\Controllers\PostssController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


// Route::get('/posts', [App\Http\Controllers\PostController::class, 'index']);

Route::apiResource('/postee', ApiPostController::class)->middleware('auth:sanctum');
Route::apiResource('/profiles', App\Http\Controllers\ProfileController::class);
// Route::apiResource('/users', App\Http\Controllers\UserController::class);
Route::get('/users/{id}/profile', [UserController::class, 'getProfile']);
Route::put('/users/{id}/profile', [UserController::class, 'updateProfile']);
Route::get('/users/{id}/posts', [UserController::class, 'getPosts']);
Route::post('/users/{id}/posts', [UserController::class, 'createPost']);

Route::post('/post/{id}/tags/{idta}', [App\Http\Controllers\PostController::class, 'addTags']);
Route::get('/post/{id}/tags', [App\Http\Controllers\PostController::class, 'getPostTags']);
Route::get('/tag/{id}/posts', [App\Http\Controllers\PostController::class, 'getTagPosts']);

Route::post('/register', [UserController::class, 'registerUser']);
Route::post('/login', [UserController::class, 'login']);
Route::post('/logout', [UserController::class, 'logout'])->middleware('auth:sanctum');

Route::get('posts/priority', [ApiPostController::class, 'getPostByPriority'])->middleware(['auth:sanctum']);

Route::get('/allPosts', [App\Http\Controllers\PostController::class, 'getAllPost'])->middleware('CheckUser');

Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('/post/{id}/favorite', [App\Http\Controllers\ApiPostController::class, 'addFavorite']);
    Route::get('/posts/favorite', [ApiPostController::class, 'favoritePosts']);
    Route::get('/user/{id}/favorite', [ApiPostController::class, 'favoritePostFor']);
    Route::get('/post/{id}/favorite', [ApiPostController::class, 'postFavoriteBy']);
});

Route::get('/adminCheck', [UserController::class, 'checkAuth'])->middleware(['auth:sanctum']);
