<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UseSeeder extends Seeder
{
    public function run()
    {
        // Hachage du mot de passe
        $password = Hash::make('password123'); // Remplacez par le mot de passe souhaité

        // Insertion de l'utilisateur avec type 'medecin'
        DB::table('users')->insert([
            'name' => 'Dr.Houda Doe', // Nom de l'utilisateur
            'email' => 'DrH@gmail.com', // Email de l'utilisateur
            'email_verified_at' => now(), // Date actuelle pour email vérifié
            'password' => $password, // Mot de passe haché
            'type' => 'medecin', // Type de l'utilisateur (medecin, patient, admin)
            'created_at' => now(), // Date de création
            'updated_at' => now(), // Date de mise à jour
        ]);
    }
}
