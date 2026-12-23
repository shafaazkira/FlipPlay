<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\UserController;

// --- PUBLIC ROUTE ---
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

// User bisa lihat katalog media (tanpa login)
Route::get('/media', [MediaController::class, 'index']);
Route::get('/media/{media}', [MediaController::class, 'show']);

// --- PROTECTED ROUTE (Semua user login) ---
Route::middleware('auth:api')->group(function () {
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    // Rute koleksi media milik user (Modul 4)
    Route::get('/users/{user}/collection', [UserController::class, 'showCollection']);
    Route::post('/users/{user}/collection', [UserController::class, 'addToCollection']);
    Route::delete('/users/{user}/collection/{media}', [UserController::class, 'removeFromCollection']);
});

// --- CREATOR ONLY ROUTE ---
Route::middleware(['auth:api', 'role:creator'])->group(function () {
    // Hanya Creator yang bisa tambah/edit/hapus media
    Route::post('/media', [MediaController::class, 'store']);
    Route::put('/media/{media}', [MediaController::class, 'update']);
    Route::delete('/media/{media}', [MediaController::class, 'destroy']);
    Route::put('/media/{media}', [MediaController::class, 'update']);
    Route::patch('/media/{media}', [MediaController::class, 'update']); // Boleh pakai PATCH atau PUT
    
});