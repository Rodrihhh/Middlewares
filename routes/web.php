<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\CheckAuth;
use App\Http\Middleware\CheckAdmin;
use App\Http\Middleware\CheckAge;

// Rutas Públicas
Route::view('/', 'home');
Route::view('/login', 'login');
Route::view('/register', 'register');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

// Rutas Protegidas
Route::middleware([CheckAuth::class])->group(function() {
    Route::view('/panel', 'panel-usuario');

    Route::middleware([CheckAge::class])->group(function() {
        Route::view('/casino', 'casino');
    });

    Route::middleware([CheckAdmin::class])->group(function() {
        Route::view('/admin', 'panel-admin');
    });
});