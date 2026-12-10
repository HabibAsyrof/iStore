<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Display the login form.
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route(Auth::user()->isAdmin() ? 'admin.index' : 'home');
        }

        return view('auth.login');
    }

    /**
     * Authenticate a user or prompt registration if account is not yet in database.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! User::where('email', $credentials['email'])->exists()) {
            return redirect()
                ->route('register')
                ->withInput(['email' => $credentials['email']])
                ->with('info', 'Akun dengan email tersebut belum terdaftar. Silakan buat akun terlebih dahulu.');
        }

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $defaultDestination = Auth::user()->isAdmin()
                ? route('admin.index')
                : route('home');

            return redirect()->intended($defaultDestination);
        }

        return back()
            ->withErrors(['email' => 'Password yang Anda masukkan salah.'])
            ->onlyInput('email');
    }

    /**
     * Display the registration form.
     */
    public function showRegisterForm()
    {
        if (Auth::check()) {
            return redirect()->route(Auth::user()->isAdmin() ? 'admin.index' : 'home');
        }

        return view('auth.register');
    }

    /**
     * Register a new customer account.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => 'user',
            'password' => $validated['password'],
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->intended(route('home'))
            ->with('success', 'Akun berhasil dibuat! Selamat datang di JPhone.');
    }

    /**
     * Log the authenticated user out.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Anda berhasil keluar.');
    }
}
