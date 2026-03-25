<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SecretaireSeeder extends Seeder
{
    public function run()
    {
        // Hachage du mot de passe
        $password = Hash::make('password123'); // Remplacez par le mot de passe souhaité

        // Insertion de l'utilisateur avec type 'secretaire'
        DB::table('users')->insert([
            'name' => ' admin', // Nom de l'utilisateur
            'email' => 'admin@gmail.com', // Email de l'utilisateur
            'email_verified_at' => now(), // Date actuelle pour email vérifié
            'password' => $password, // Mot de passe haché
            'type' => 'admin', // Type de l'utilisateur (secretaire)
            'created_at' => now(), // Date de création
            'updated_at' => now(), // Date de mise à jour
        ]);
    }
}

