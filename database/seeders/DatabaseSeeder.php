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

        User::updateOrCreate(
            ['email' => 'admin@porttrack.com'],
            [
                'name' => 'Administrateur PAC',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => $verifiedAt,
            ]
        );

        User::updateOrCreate(
            ['email' => 'agent1@porttrack.com'],
            [
                'name' => 'Agent Sécurité 1',
                'password' => Hash::make('password'),
                'role' => 'agent',
                'email_verified_at' => $verifiedAt,
            ]
        );

        User::updateOrCreate(
            ['email' => 'agent2@porttrack.com'],
            [
                'name' => 'Agent Sécurité 2',
                'password' => Hash::make('password'),
                'role' => 'agent',
                'email_verified_at' => $verifiedAt,
            ]
        );

        // Création de 5 balises GPS de test pour le projet
        $balisesImeis = ['GPS-1001', 'GPS-1002', 'GPS-1003', 'GPS-1004', 'GPS-1005'];
        foreach ($balisesImeis as $imei) {
            \App\Models\BaliseGps::updateOrCreate(
                ['imei' => $imei],
                ['statut' => 'disponible']
            );
        }
    }
}
