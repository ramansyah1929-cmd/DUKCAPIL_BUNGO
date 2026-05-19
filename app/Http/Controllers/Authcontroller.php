<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use Illuminate\Routing\Controller;

class AuthController extends Controller
{
    // Tampilkan halaman login
    public function login()
    {
       return view('auth.login');
    }

    // Proses login
    public function authenticate(Request $request)
    {
        // Validasi input
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required']
        ]);

        // Coba login
        if (Auth::attempt($credentials, $request->remember)) {

            // Regenerate session (security)
            $request->session()->regenerate();

            return redirect()->intended('/dashboard');
        }

        // Jika gagal
        return back()->with('error', 'Email atau password salah!');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('aut.login');
    }

// dashboard
 public function index()
    {
        return view('admin.dashboard');
    }
}