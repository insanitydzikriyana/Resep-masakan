<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ResepController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/logout', function () {
    session()->forget('user');
    return redirect('/login');
});

// ✅ Dashboard jadi halaman utama
Route::get('/dashboard', [ResepController::class, 'index'])->name('dashboard');
