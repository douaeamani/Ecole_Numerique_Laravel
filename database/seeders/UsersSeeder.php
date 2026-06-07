<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class UsersSeeder extends Seeder
{
    public function run(): void
    {
        // Désactiver les contraintes de clés étrangères
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        User::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Créer le directeur
        User::create([
            'name'     => 'Directeur',
            'email'    => 'directeur@ecole.com',
            'password' => Hash::make('directeur123'),
            'role'     => 'directeur',
        ]);

        // Créer les professeurs
        $profs = [
            ['name' => 'Prof Ali',  'email' => 'ali@ecole.com',  'password' => Hash::make('professeur1')],
            ['name' => 'Prof Ahmed',  'email' => 'ahmed@ecole.com',  'password' => Hash::make('professeur2')],
            ['name' => 'Prof Amal', 'email' => 'amal@ecole.com', 'password' => Hash::make('professeur3')],
        ];

        foreach ($profs as $prof) {
            User::create([
                'name'     => $prof['name'],
                'email'    => $prof['email'],
                'password' => $prof['password'],
                'role'     => 'prof',
            ]);
        }
    }
}