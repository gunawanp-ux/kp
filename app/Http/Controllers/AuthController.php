<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // 🔹 Halaman login admin
    public function showLogin()
    {
        return view('login'); // resources/views/login.blade.php
    }

    // 🔹 Proses login admin
    public function login(Request $request)
    {
        // Validasi input
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required'
        ]);

        $credentials = $request->only('email', 'password');

        // Coba login dengan guard web (admin)
        if (Auth::guard('web')->attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()
                ->route('home')
                ->with('success', 'Berhasil login sebagai admin!');
        }

        // Gagal login
        return back()->with('login_failed', 'Email atau password salah!');
    }

    // 🔹 Logout admin
    public function logout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Berhasil logout.');
    }
}
