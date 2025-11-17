<?php

use App\Http\Controllers\ApiPostController;
use App\Http\Controllers\PostssController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


// Route::get('/posts', [App\Http\Controllers\PostController::class, 'index']);

Route::apiResource('/posts', ApiPostController::class);
