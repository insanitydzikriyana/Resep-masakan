<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserLogin;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{

    
    // ✅ Halaman Login
    public function showLogin() {
        if (session()->has('id_user')) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    // ✅ Halaman Register
    public function showRegister() {
        if (session()->has('id_user')) {
            return redirect()->route('dashboard');
        }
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

        return redirect()->route('login')->with('success', 'Registrasi berhasil, silakan login.');
    }

    // ✅ Proses Login
    public function login(Request $request) {
        $user = UserLogin::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            session([
                'id_user' => $user->id,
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
        return redirect()->route('login')->with('success', 'Anda telah logout.');
    }
}
