<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Utilisateur;
use Illuminate\Support\Facades\Hash;

class UtilisateurSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Admin Account
        Utilisateur::updateOrCreate(
            ['email' => 'adminyassin@gmail.com'],
            [
                'name'          => 'Admin Yassin',
                'password'      => Hash::make('aaa'),
                'role'          => 'admin',
                'status'        => 'actif',
                'date_creation' => now(),
            ]
        );

        // 2. Manager Account
        Utilisateur::updateOrCreate(
            ['email' => 'manager@gmail.com'],
            [
                'name'          => 'Manager Account',
                'password'      => Hash::make('aaa'),
                'role'          => 'manager',
                'status'        => 'actif',
                'date_creation' => now(),
            ]
        );
    }
}
