<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Creates the admin account from the environment, never from a literal.
 *
 * The password used to be hard-coded here. This repository is public, so that
 * published a working production login to anyone who read the file — and it
 * stays in the git history, which is why the live password must be a NEW one
 * rather than the old literal moved into .env.
 *
 * Set in .env (never committed):
 *
 *     ADMIN_EMAIL=you@yourdomain.com
 *     ADMIN_PASSWORD=<a long random password>
 *
 * With no ADMIN_PASSWORD set, a random one is generated and the account cannot
 * be signed into — deliberately. A seeder that silently creates a known default
 * on a live server is how sites get taken over; use the password reset flow, or
 * set the variable and reseed.
 */
class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Retire any legacy admin rows, including the one this seeder used to
        // create with a published password.
        User::whereIn('email', ['admin@vehiclebattery.test'])->delete();

        $email = env('ADMIN_EMAIL', 'admin@trikutibattery.com');
        $password = env('ADMIN_PASSWORD');

        if (blank($password)) {
            $password = Str::random(40);
            $this->command?->warn(
                'ADMIN_PASSWORD is not set — the admin account was created with a random '
                . 'password and cannot be signed into. Set ADMIN_PASSWORD in .env and reseed.'
            );
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'is_admin' => true,
                'name' => 'Admin',
                'phone' => null, // avoid conflicts with the unique constraint on users.phone
                'password' => Hash::make($password),
                'email_verified_at' => now(),
                'status' => 'active',
            ],
        );
    }
}
