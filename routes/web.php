<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ResepController;
use App\Http\Controllers\ProfileController;

Route::get('/profile', [ProfileController::class, 'index'])
    ->middleware('auth.session')
    ->name('profile.index');

Route::post('/profile/update-foto', [ProfileController::class, 'updatePhoto'])->name('profile.updateFoto');
Route::get('/kategori/{kategori}', [\App\Http\Controllers\ResepController::class, 'kategori'])->name('kategori.show');




// ========================
// AUTH ROUTES
// ========================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');



    // Dashboard
    Route::get('/dashboard', [ResepController::class, 'index'])->name('dashboard');

    // Makanan saya
    Route::get('/makanan-saya', [ResepController::class, 'makananSaya'])->name('makanan.saya');

    // CRUD Resep
    Route::get('/resep/create', [ResepController::class, 'create'])->name('resep.create');
    Route::post('/resep', [ResepController::class, 'store'])->name('resep.store');
    Route::get('/resep/{id}/edit', [ResepController::class, 'edit'])->name('resep.edit');
    Route::put('/resep/{id}', [ResepController::class, 'update'])->name('resep.update');
    Route::delete('/resep/{id}', [ResepController::class, 'destroy'])->name('resep.destroy');
    