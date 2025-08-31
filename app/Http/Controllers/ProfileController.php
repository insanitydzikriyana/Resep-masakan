<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    // Halaman utama profil
    public function index()
    {
        // Cek apakah user sudah login via session
        if (!session()->has('user')) {
            return redirect()->route('login')->with('error', 'Silakan login dulu.');
        }

        // Ambil data user dari session
        $user = [
            'name' => session('user'),
            'email' => session('email'),
        ];

        return view('profile.index', compact('user'));
    }

    // Halaman edit profil
    public function edit()
    {
        if (!session()->has('user')) {
            return redirect()->route('login')->with('error', 'Silakan login dulu.');
        }

        $user = [
            'name' => session('user'),
            'email' => session('email'),
        ];

        return view('profile.edit', compact('user'));
    }

    // Update data profil
    public function update(Request $request)
    {
        if (!session()->has('user')) {
            return redirect()->route('login')->with('error', 'Silakan login dulu.');
        }

        // contoh update: simpan ke DB kalau ada model User
        // sekarang cukup redirect saja
        return redirect()->route('profile.index')->with('success', 'Profil berhasil diperbarui.');
    }

    // Ganti password
    public function password()
    {
        if (!session()->has('user')) {
            return redirect()->route('login')->with('error', 'Silakan login dulu.');
        }

        return view('profile.password');
    }

    public function updatePassword(Request $request)
    {
        if (!session()->has('user')) {
            return redirect()->route('login')->with('error', 'Silakan login dulu.');
        }

        // proses ubah password disini
        return redirect()->route('profile.index')->with('success', 'Password berhasil diperbarui.');
    }
}
