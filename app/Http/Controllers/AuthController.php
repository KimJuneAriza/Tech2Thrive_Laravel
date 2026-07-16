<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function showRegister()
    {
        return view('register');
    }

    public function register(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',

        'email' => 'required|email:rfc,dns|unique:users,email',

        'password' => [
            'required',
            'min:8',
            'regex:/[a-z]/',      // lowercase
            'regex:/[A-Z]/',      // uppercase
            'regex:/[0-9]/',      // number
            'regex:/[@$!%*#?&]/', // symbol
        ],
        'password_confirmation' => [
            'required',
            'same:password',
        ],
    ], [

        'email.email' => 'Please enter a valid email address.',

        'email.unique' => 'This email is already registered.',

        'password.min' => 'Password must be at least 8 characters.',

        'password.regex' => 'Password must contain an uppercase letter, lowercase letter, number, and special character.',

       'password_confirmation.required' => 'Please confirm your password.',
        'password_confirmation.same' => 'Passwords do not match.', 
    ]);

    User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'password' => Hash::make($validated['password']),
    ]);

    return redirect('/login')
            ->with('success', 'Registration successful! You may now log in.');
}

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            return redirect('/dashboard');
        }

        return back()->withErrors([
            'email' => 'Invalid email or password.',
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