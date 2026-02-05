<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User; 
use Illuminate\Support\Facades\Hash; // Untuk enkripsi password

class AuthController extends Controller
{
    // --- LOGIN ---
    public function index()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();

            // LOGIKA: Jika Admin -> Dashboard, Jika Turis -> Peta
            if (auth()->user()->email === 'admin@gmail.com') {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('home');
        }

        return back()->withErrors(['email' => 'Email atau password salah.']);
    }

    // --- REGISTER (BARU) ---
    public function register_form()
    {
        return view('auth.register');
    }

    public function register_process(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users', // Email tidak boleh kembar
            'password' => 'required|min:6|confirmed' // Password harus diketik ulang (confirmation)
        ]);

        // 2. Simpan User Baru
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    // --- LOGOUT ---
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}