<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ResepController;
use Illuminate\Support\Facades\Route;

// Dashboard / halaman utama
Route::get('/dashboard', [ResepController::class, 'index'])->name('dashboard');

//halaman makanan saya
Route::get('/makanan-saya', [ResepController::class, 'makananSaya'])->name('makanan.saya');


// Resep (CRUD)
Route::get('/resep/create', [ResepController::class, 'create'])->name('resep.create');
Route::post('/resep', [ResepController::class, 'store'])->name('resep.store');
Route::get('/resep/{id}/edit', [ResepController::class, 'edit'])->name('resep.edit');
Route::put('/resep/{id}', [ResepController::class, 'update'])->name('resep.update');
Route::delete('/resep/{id}', [ResepController::class, 'destroy'])->name('resep.destroy');

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/logout', function () {
    session()->forget(['user', 'id_user']);
    return redirect('/login');

    Route::get('/profile', function () {
    return view('profile');
})->name('profile');

});
