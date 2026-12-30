<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Show form so users can create an account
     */
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    /**
     * Register new users
     */
    public function register(Request $request)
    {
        $credentials = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|max:255',
        ]);

        if (Auth::attempt($credentials))
            return redirect('/');
        else
            return back()->withErrors(['email' => 'The provided credentials are invalid.']);
    }

    /**
     * Show form so users can login
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Log users in
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:8|max:255',
        ]);

        if (Auth::attempt($credentials))
            return redirect('/');
        else
            return back()->withErrors(['email' => 'The provided credentials are incorrect.']);
    }

    /**
     * Log users out
     */
    public function logout()
    {
        Auth::logout();

        return redirect('/');
    }
}
