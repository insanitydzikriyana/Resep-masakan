<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserLogin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function showLogin() {
        return view('auth.login');
    }

   

    public function showRegister() {
        return view('auth.register');
    }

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

    public function login(Request $request) {
    $user = UserLogin::where('email', $request->email)->first();

    if ($user && Hash::check($request->password, $user->password)) {
        Session::put('user', $user->nama);

        // ✅ arahkan ke route dashboard
        return redirect()->route('dashboard');
    }

    return back()->withErrors(['email' => 'Email atau password salah']);
}

public function deleteAccount(Request $request)
{
    $userName = session('user');
    $user = UserLogin::where('nama', $userName)->first();

    if ($user) {
        $user->delete();
        session()->forget('user');
        return redirect('/register')->with('success', 'Akun berhasil dihapus.');
    }

    // ✅ kalau akun tidak ada, arahkan ke dashboard
   return redirect()->route('dashboard')->withErrors(['error' => 'Akun tidak ditemukan.']);




}
}