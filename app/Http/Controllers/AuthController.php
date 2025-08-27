<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            
            // Check if user is verified
            if (!$user->isVerified()) {
                Auth::logout();
                throw ValidationException::withMessages([
                    'email' => ['Akun Anda belum diverifikasi. Silakan verifikasi email dan nomor HP terlebih dahulu.'],
                ]);
            }
            
            $request->session()->regenerate();

            // Log successful login
            ActivityLogService::logLogin($user);
            
            if ($user->isAdmin()) {
                return redirect()->intended('/admin/dashboard');
            } elseif ($user->isDriver()) {
                return redirect()->intended('/driver/dashboard');
            } else {
                return redirect()->intended('/dashboard');
            }
        }

        throw ValidationException::withMessages([
            'email' => ['Email atau password salah.'],
        ]);
    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        // Log logout
        if ($user) {
            ActivityLogService::logLogout($user);
        }
        
        return redirect('/login');
    }
}
