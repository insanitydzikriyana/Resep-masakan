<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserLogin;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        $user = UserLogin::find(Session::get('id_user'));
        return view('profile.index', compact('user'));
    }

    public function update(Request $request)
    {
        $user = UserLogin::find(Session::get('id_user'));

        $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|unique:user_login,email,'.$user->id_user.',id_user',
            'password' => 'nullable|min:6|confirmed',
            'foto' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $user->nama = $request->nama;
        $user->email = $request->email;

        if ($request->password) {
            $user->password = Hash::make($request->password);
        }

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/profile'), $filename);
            $user->foto = $filename;
        }

        $user->save();

        // Update session
        Session::put('user', $user->nama);
        Session::put('email', $user->email);

        return back()->with('success', 'Profil berhasil diperbarui!');
    }
}
