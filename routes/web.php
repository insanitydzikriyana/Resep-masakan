<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;


Route::delete('/delete-account', [AuthController::class, 'deleteAccount'])->name('delete.account');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/dashboard', function () {
    if (!session('user')) {
        return redirect('/login');
    }
    return view('dashboard.index');
});

Route::get('/logout', function () {
    session()->forget('user');
    return redirect('/login');
});

