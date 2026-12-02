<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Display the login form
    public function showLogin()
    {
        return view('auth.login');
    }

    // Handle login form submission
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Check whether the credentials are correct
        if (Auth::attempt($validated)) {

            // Prevent session fixation
            $request->session()->regenerate();

            return redirect()->intended(route('courses.index'));
        }

        return back()->withErrors([
            'email' => 'Invalid email or password.',
        ])->onlyInput('email');
    }

    // Display the registration form
    public function showRegister()
    {
        return view('auth.register');
    }

    // Handle registration form submission
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Create a new user
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);

        // Automatically log in the registered user
        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->route('courses.index');
    }

    // Handle logout request
    public function logout(Request $request)
    {
        Auth::logout();

        // Destroy the existing session
        $request->session()->invalidate();

        // Generate a new CSRF token
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}