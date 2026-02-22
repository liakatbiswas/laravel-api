<?php

use App\Http\Controllers\Api\PostIndexController;
use App\Http\Controllers\Api\PostShowController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/posts', PostIndexController::class);
Route::get('/posts/{post:slug}', PostShowController::class);
