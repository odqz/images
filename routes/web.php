<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\FolderController;
use App\Http\Controllers\ImageController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::redirect('/', '/login');

    // Register routes
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register');

    // Login routes
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login');
});

Route::middleware('auth')->group(function () {
    Route::redirect('/', '/folders');

    Route::resource('/folders', FolderController::class)->name('folders', FolderController::class);
    Route::resource('/images', ImageController::class)->name('images', ImageController::class);

    // Logout routes
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::delete('/logout', [AuthController::class, 'logout'])->name('logout');
});