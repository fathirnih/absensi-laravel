<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin() {
        return view('auth.login');
    }

    public function login(Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            if ($user->role === 'mentor') {
                return redirect()->route('dashboard.mentor');
            } else {
                return redirect()->route('dashboard.siswa');
            }
        }

        return back()->with('error', 'Email atau password salah.');
    }

    public function showRegister() {
        return view('auth.register');
    }

   public function register(Request $request) {
    $request->validate([
        'name' => 'required|string',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:6|confirmed',
    ]);

    User::create([
        'name' => $request->name,
        'email'=> $request->email,
        'password' => Hash::make($request->password),
        'role' => 'siswa' // default siswa
    ]);

    // Jangan login otomatis, tapi redirect ke halaman login
    return redirect()->route('login')->with('success', 'Akun berhasil dibuat, silakan login.');
}



    public function logout(Request $request) {
        Auth::logout();
        return redirect()->route('login');
    }
}
