<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\UserController;

// CRUD Media
Route::apiResource('media', MediaController::class);

// Custom Action Koleksi
Route::get('/users/{user}/collection', [UserController::class, 'showCollection']);
Route::post('/users/{user}/collection', [UserController::class, 'addToCollection']);
Route::delete('/users/{user}/collection/{media}', [UserController::class, 'removeFromCollection']);