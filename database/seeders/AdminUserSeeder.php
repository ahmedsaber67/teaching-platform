<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Creates the admin login. Change the password right after the first
     * login, or set SEED_ADMIN_EMAIL / SEED_ADMIN_PASSWORD in .env before
     * running the seeder.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => env('SEED_ADMIN_EMAIL', 'admin@example.com')],
            [
                'name' => env('SEED_ADMIN_NAME', 'Admin'),
                'password' => env('SEED_ADMIN_PASSWORD', 'password'),
                'role' => User::ROLE_ADMIN,
            ]
        );
    }
}
