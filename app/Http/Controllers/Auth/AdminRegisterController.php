<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminRegisterController extends Controller
{
    /**
     * Tampilkan form registrasi admin
     */
    public function showRegisterForm()
    {
        return view('auth.register'); // pastikan ada file resources/views/auth/admin-register.blade.php
    }

    /**
     * Proses registrasi admin
     */
    public function register(Request $request)
    {
        // 🔹 Validasi input
        $request->validate([
            'nama'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:admins,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        // 🔹 Simpan ke database
        Admin::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password), // password di-hash
        ]);

        // 🔹 Redirect setelah berhasil
        return redirect()->route('login')->with('success', 'Registrasi admin berhasil! Silakan login.');
    }
}
