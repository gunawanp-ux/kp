<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    // Menampilkan form ganti password
    public function showChangePasswordForm()
    {
        return view('change-password');
    }

    // Proses ubah password
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        if (!Hash::check($request->current_password, Auth::user()->password)) {
            return back()->with("error", "Password lama tidak sesuai.");
        }

        Auth::user()->update([
            'password' => Hash::make($request->new_password),
        ]);

        return back()->with("success", "Password berhasil diubah!");
    }
}
