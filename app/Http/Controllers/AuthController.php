<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Services\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('pages.auth.login');
    }

    public function login(LoginRequest $request, AuthService $auth): RedirectResponse
    {
        if (! $auth->attemptLogin($request->only('email', 'password'), $request->boolean('remember'))) {
            return back()->withInput()->with('error', 'Identifiants invalides.');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'))->with('success', 'Connexion réussie.');
    }

    public function showRegister(): View
    {
        return view('pages.auth.register');
    }

    public function register(RegisterRequest $request, AuthService $auth): RedirectResponse
    {
        $user = $auth->register($request->validated());

        Auth::login($user);

        return redirect()->route('dashboard')->with('success', 'Bienvenue sur Koma !');
    }

    public function logout(Request $request, AuthService $auth): RedirectResponse
    {
        $auth->logout($request);

        return redirect()->route('login')->with('success', 'Vous avez été déconnecté.');
    }
}
