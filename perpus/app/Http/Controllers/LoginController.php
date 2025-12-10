<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    /**
     * Show login form
     */
    public function showLoginForm()
    {
        return view('login');
    }

    /**
     * Authenticate user login
     */
    public function authenticate(Request $request)
    {
        // Validate input
        $validated = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // Find user by username
        $user = User::where('username', $validated['username'])->first();

        // Check if user exists and password is correct
        if ($user && Hash::check($validated['password'], $user->password)) {
            // Login successful
            Auth::login($user);
            return redirect('/perpus')->with('success', 'Login successful!');
        }

        // Login failed
        return back()->with('error', 'Invalid username or password');
    }

    /**
     * Logout user
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login')->with('success', 'Logged out successfully');
    }

    /**
     * Guest login (access without authentication)
     */
    public function guestLogin()
    {
        $user = User::where('username', 'guest')->first();
        
        if ($user) {
            Auth::login($user);
            return redirect('/perpus')->with('success', 'Welcome as guest!');
        }

        return back()->with('error', 'Guest access not available');
    }
}
