<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Show the login screen.
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    /**
     * Simulation login bypass to easily swap roles.
     */
    public function loginBypass(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'pin' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user) {
            if ($user->pin !== $request->pin) {
                return redirect()->back()->with('error', 'PIN salah! Silakan coba lagi.');
            }

            Auth::login($user);
            return redirect()->route('dashboard')->with('success', 'Selamat datang kembali, ' . $user->name . '!');
        }

        return redirect()->back()->with('error', 'Gagal masuk sebagai pengguna simulasi.');
    }

    /**
     * Logout action.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil keluar.');
    }
}
