<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PegawaiAccount;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PegawaiAuthController extends Controller
{
    
    public function showLogin()
    {
        return view('pegawai.login');
    }


    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::guard('pegawai')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('pegawai.dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->withInput();
    }


    public function showRegister()
    {
        return view('pegawai.register');
    }


    public function register(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:255',
            'email'    => 'required|email|unique:pegawai_accounts,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $pegawai = PegawaiAccount::create([
            'nama'     => $request->nama,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::guard('pegawai')->login($pegawai);

        return redirect()->route('pegawai.dashboard');
    }


    public function logout(Request $request)
    {
        Auth::guard('pegawai')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('pegawai.login');
    }
}
