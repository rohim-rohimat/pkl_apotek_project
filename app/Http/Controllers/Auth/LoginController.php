<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // hanya user yang role=user dan belum diverifikasi yang ditolak
            if ($user->role === 'user' && !$user->is_verified) {
                Auth::logout();
                return redirect('/login')->with('error', 'Your account has not been verified by admin.');
            }

            if ($user->status === 'rejected') {
                Auth::logout();
                return redirect('/login')->with('error', 'Your account has been rejected and cannot login.');
            }

            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'email' => 'Incorrect email or password.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
