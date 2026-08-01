<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

/**
 * Seeds the base roles used across the app.
 *
 * Required before any registration can succeed: AuthService::register()
 * assigns the "user" role to every new account, which throws
 * RoleDoesNotExist if this seeder hasn't run yet.
 */
class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        Role::findOrCreate('admin');
        Role::findOrCreate('user');
    }
}
