<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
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
    // Home page with information for eloquent orm practice
    Route::redirect('/', '/dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::post('/items', [ItemController::class, 'store'])->name('items.store');

    Route::get('/{path}', [ItemController::class, 'handlePath'])
        ->where('path', '.*')
        ->name('items.path');

    Route::resource('/items', ItemController::class)
        ->only(['store', 'edit', 'update', 'destroy'])
        ->name('items', ItemController::class);

    // Logout routes
    Route::delete('/logout', [AuthController::class, 'logout'])->name('logout');
});