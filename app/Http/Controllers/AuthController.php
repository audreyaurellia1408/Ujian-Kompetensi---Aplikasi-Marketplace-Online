<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman form login admin.
     * Disesuaikan dengan template penguji: resources/views/pages/auth/login.blade.php
     */
    public function showLogin()
    {
        return view('pages.auth.login');
    }

    /**
     * Memproses autentikasi login admin menggunakan email & password.
     */
    public function login(Request $request)
    {
        // Validasi input email dan password
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // Cek kredensial user di database
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/admin/dashboard');
        }

        // Kembali dengan pesan error jika login gagal
        return back()->with('error', 'Email atau Password yang Anda masukkan salah!');
    }

    /**
     * Memproses logout admin dan mereset session.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}