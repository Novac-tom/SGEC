<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Compte administrateur
        User::create([
            'nom'      => 'ADMINISTRATEUR',
            'prenom'   => 'Super',
            'name'     => 'Super ADMINISTRATEUR',
            'email'    => 'admin@prefecture-abomey.bj',
            'password' => Hash::make('Admin@2026'),
            'role'     => 'admin',
            'actif'    => true,
        ]);

        // Compte superviseur
        User::create([
            'nom'      => 'KOSSOU',
            'prenom'   => 'Jean',
            'name'     => 'Jean KOSSOU',
            'email'    => 'j.kossou@prefecture-abomey.bj',
            'password' => Hash::make('Agent@2026'),
            'role'     => 'superviseur',
            'actif'    => true,
        ]);

        // Compte agent
        User::create([
            'nom'      => 'HOUNSA',
            'prenom'   => 'Awa',
            'name'     => 'Awa HOUNSA',
            'email'    => 'a.hounsa@prefecture-abomey.bj',
            'password' => Hash::make('Agent@2026'),
            'role'     => 'agent',
            'actif'    => true,
        ]);
    }
}