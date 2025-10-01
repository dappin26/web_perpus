<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Process the login.
     */
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // First try with email field
        $credentials = [
            'email' => $request->username,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            if (Auth::user()->isAdmin()) {
                session(['is_admin' => true]); // For backward compatibility
                return redirect()->route('admin.dashboard');
            } else {
                session(['is_user' => true, 'user_name' => Auth::user()->name]); // For backward compatibility
                return redirect('/');
            }
        }
        
        // If email login fails, try username
        $credentials = [
            'username' => $request->username,
            'password' => $request->password,
        ];
        
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            if (Auth::user()->isAdmin()) {
                session(['is_admin' => true]); // For backward compatibility
                return redirect()->route('admin.dashboard');
            } else {
                session(['is_user' => true, 'user_name' => Auth::user()->name]); // For backward compatibility
                return redirect('/');
            }
        }

        // If we reach here, authentication failed
        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ])->withInput($request->only('username'));
    }

    /**
     * Show the registration form.
     */
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    /**
     * Process the registration.
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'student', // Changed from 'user' to 'student' to match enum values
        ]);

        Auth::login($user);
        
        return redirect()->intended('/');
    }

    /**
     * Log the user out.
     */
    public function logout(Request $request)
    {
        // Clear all session data first
        session()->forget(['is_admin', 'is_user', 'user_name']);
        
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/');
    }
}
