<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ResepController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KategoriController;
use App\Http\Middleware\CekLogin;

// ========================
// AUTH ROUTES
// ========================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// ========================
// HALAMAN UMUM
// ========================
Route::get('/', [ResepController::class, 'index'])->name('dashboard');
Route::get('/dashboard', [ResepController::class, 'index']); // alias
Route::get('/kategori/{nama}', [KategoriController::class, 'show'])->name('kategori.show');

// Detail resep
Route::get('/reseps/{id}', [ResepController::class, 'show'])->name('reseps.show');

// ========================
// HALAMAN KHUSUS LOGIN
// ========================
Route::middleware([CekLogin::class])->group(function () {
    // Makanan saya
    Route::get('/makanan-saya', [ResepController::class, 'makananSaya'])->name('makanan.saya');

    // CRUD Resep
    Route::get('/resep/create', [ResepController::class, 'create'])->name('resep.create');
    Route::post('/resep', [ResepController::class, 'store'])->name('resep.store');
    Route::get('/resep/{id}/edit', [ResepController::class, 'edit'])->name('resep.edit');
    Route::put('/resep/{id}', [ResepController::class, 'update'])->name('resep.update');
    Route::delete('/resep/{id}', [ResepController::class, 'destroy'])->name('resep.destroy');
    


    // Profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/password', [ProfileController::class, 'password'])->name('profile.password');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
});
