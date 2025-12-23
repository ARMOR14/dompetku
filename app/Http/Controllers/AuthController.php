<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function processLogin(Request $request)
    {
        $email = $request->email;
        $password = $request->password;

        // HARD CODE LOGIN
        if ($email === 'admin@dompetku.com' && $password === 'admin') {
            session(['is_logged_in' => true]);
            return redirect('/')->with('success', 'Login berhasil!');
        }

        return back()->with('error', 'Email atau Password salah!');
    }

    public function logout()
    {
        session()->forget('is_logged_in');
        return redirect('/login')->with('success', 'Logout berhasil');
    }
}
