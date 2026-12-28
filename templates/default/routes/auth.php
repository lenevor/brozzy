<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\UserController;
use Syscodes\Components\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])
        ->name('register');

    Route::post('register', [RegisteredUserController::class, 'store']);

    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store']);
    
});

Route::middleware('auth')->group(function () {
    Route::middleware('can:ver-menu-admin')->group(function () {
        Route::resource('/users', UserController::class)->names('posts');
    });
    
    Route::post('/logout', [AuthenticatedSessionController::class, 'logout'])->name('logout');
});