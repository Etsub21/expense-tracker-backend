<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticatedSessionController extends Controller
{
    // Show login form
    public function create()
    {
        return view('auth.login');
    }

    // Handle login
    public function store(Request $request)
    {
        \Illuminate\Support\Facades\Log::info('Login attempt:', $request->all());
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            $request->session()->regenerate();
            
            if ($request->wantsJson()) {
                return response()->json([
                    'user' => Auth::user(),
                    'message' => 'Login successful',
                ]);
            }

            return redirect()->intended('/dashboard');
        }

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'The provided credentials do not match our records.',
            ], 422);
        }

        return back()->withErrors([
            'email' => 'Wrong email or password.',
        ]);
    }

    // Handle logout
    public function destroy(Request $request)
    {
        \Illuminate\Support\Facades\Log::info('Logout attempt for user: ' . (Auth::user() ? Auth::user()->email : 'none'));
        
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Logged out'], 200);
        }

        return redirect('/');
    }
}
