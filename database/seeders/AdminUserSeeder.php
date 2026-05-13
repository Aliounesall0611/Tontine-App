<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // On évite les doublons si tu relances le seeder plusieurs fois
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'], // email de connexion
            [
                'name'     => 'Admin Tontine',
                'password' => Hash::make('admin123'), // mot de passe: password
            ]
        );
    }
}
