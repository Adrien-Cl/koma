<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;

/**
 * Owns the frontend authentication domain (register/login/logout).
 * Never calls JikanService or any other Service — keeps domains decoupled.
 */
class AuthService
{
    /**
     * Create a new user account with the default "user" role.
     *
     * Role::findOrCreate is a defensive fallback: registration should never
     * hard-crash just because RolePermissionSeeder wasn't run on a given
     * environment.
     */
    public function register(array $validated): User
    {
        $user = User::create($validated);

        $role = Role::findOrCreate('user');
        $user->assignRole($role);

        return $user;
    }

    public function attemptLogin(array $credentials, bool $remember = false): bool
    {
        return Auth::attempt($credentials, $remember);
    }

    public function logout(Request $request): void
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }
}
