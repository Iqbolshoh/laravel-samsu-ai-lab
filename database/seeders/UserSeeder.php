<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Create the first admin from the ADMIN_* variables in .env.
     * Without ADMIN_PASSWORD a random password is generated and printed once.
     */
    public function run(): void
    {
        $password = env('ADMIN_PASSWORD') ?: Str::password(16, symbols: false);

        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@example.com')],
            [
                'name' => env('ADMIN_NAME', 'Admin'),
                'password' => $password,
            ],
        );

        if (! env('ADMIN_PASSWORD')) {
            $this->command?->warn('Admin password (save it now): ' . $password);
        }
    }
}
