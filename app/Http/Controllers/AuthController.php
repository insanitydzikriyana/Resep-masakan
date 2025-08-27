<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserLogin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    // ✅ Halaman Login
    public function showLogin() {
        return view('auth.login');
    }

    // ✅ Halaman Register
    public function showRegister() {
        return view('auth.register');
    }

    // ✅ Proses Register
    public function register(Request $request) {
        $request->validate([
            'email' => 'required|email|unique:user_login,email',
            'nama' => 'required|string|max:100',
            'password' => 'required|min:6|confirmed'
        ]);

        UserLogin::create([
            'email' => $request->email,
            'nama' => $request->nama,
            'password' => Hash::make($request->password)
        ]);

        return redirect('/login')->with('success', 'Registrasi berhasil, silakan login.');
    }

    // ✅ Proses Login
    public function login(Request $request) {
    $user = UserLogin::where('email', $request->email)->first();

    if ($user && Hash::check($request->password, $user->password)) {
        // Simpan data user ke session
        session([
            'id_user' => $user->id,  // pastikan kolom pk di tabel user_login = id
            'user'    => $user->nama,
            'email'   => $user->email,
        ]);

        return redirect()->route('dashboard')->with('success', 'Login berhasil!');
    }

    return back()->withErrors(['email' => 'Email atau password salah']);
}


    // ✅ Logout
    public function logout() {
        session()->forget(['id_user', 'user', 'email']);
        return redirect('/login')->with('success', 'Anda telah logout.');
    }

    // ✅ Hapus Akun
    public function deleteAccount() {
        $userId = session('id_user');
        $user = UserLogin::find($userId);

        if ($user) {
            $user->delete();
            session()->forget(['id_user', 'user', 'email']);
            return redirect('/register')->with('success', 'Akun berhasil dihapus.');
        }

        return redirect()->route('dashboard')->withErrors(['error' => 'Akun tidak ditemukan.']);
    }
}
