<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // ── Show Login Form ───────────────────────────────────────────
    public function showLogin()
    {
        if (Auth::check()) return redirect()->route('home');
        return view('auth.login');
    }

    // ── Handle Login ──────────────────────────────────────────────
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', strtolower(trim($request->email)))->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()
                ->withErrors(['email' => 'Incorrect email or password.'])
                ->withInput($request->only('email'));
        }

        if (!$user->is_active) {
            return back()
                ->withErrors(['email' => 'Your account has been suspended.'])
                ->withInput($request->only('email'));
        }

        Auth::login($user, $request->boolean('remember'));
        $user->update(['last_login_at' => now()]);
        $request->session()->regenerate();

        return redirect()->intended(route('home'));
    }

    // ── Show Register Form ────────────────────────────────────────
    public function showRegister()
    {
        if (Auth::check()) return redirect()->route('home');
        return view('auth.register');
    }

    // ── Handle Registration ───────────────────────────────────────
    public function register(Request $request)
    {
        $request->validate([
            'username' => [
                'required', 'string', 'min:3', 'max:40', 'unique:users',
                'regex:/^[A-Za-z0-9_\-]+$/',
            ],
            'email'            => 'required|string|email|unique:users',
            'password'         => [
                'required', 'string', 'min:8', 'confirmed',
                'regex:/^(?=.*[A-Z])(?=.*[0-9])/',
            ],
            'terms'            => 'accepted',
        ], [
            'username.regex'  => 'Username may only contain letters, numbers, _ or -.',
            'password.regex'  => 'Password must include at least one uppercase letter and one number.',
            'password.confirmed' => 'Passwords do not match.',
            'terms.accepted'  => 'You must agree to the Terms of Service.',
        ]);

        $user = User::create([
            'username'       => $request->username,
            'email'          => strtolower(trim($request->email)),
            'password'       => Hash::make($request->password),
            'role'           => 0,
            'is_active'      => true,
            'email_verified' => false,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home');
    }

    // ── Logout ────────────────────────────────────────────────────
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
