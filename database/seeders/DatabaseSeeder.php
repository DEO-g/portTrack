<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $verifiedAt = now();

        User::create([
            'name' => 'Administrateur PAC',
            'email' => 'admin@porttrack.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'email_verified_at' => $verifiedAt,
        ]);

        User::create([
            'name' => 'Agent Sécurité 1',
            'email' => 'agent1@porttrack.com',
            'password' => Hash::make('password'),
            'role' => 'agent',
            'email_verified_at' => $verifiedAt,
        ]);

        User::create([
            'name' => 'Agent Sécurité 2',
            'email' => 'agent2@porttrack.com',
            'password' => Hash::make('password'),
            'role' => 'agent',
            'email_verified_at' => $verifiedAt,
        ]);
    }
}
