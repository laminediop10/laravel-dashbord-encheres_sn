<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User; 
use Illuminate\Support\Facades\Hash; 

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
		$this->call(AdminUserSeeder::class); 
		$this->call(ItemSeeder::class); 
		// Créer un compte admin
		User::create([ 
			'name' => 'Admin', 
			'email' => 'admin@example.com',
			'password' => Hash::make('password'), // change si besoin 
		]); 
		// Créer un compte utilisateur simple 
		User::create([ 
			'name' => 'Utilisateur',
			'email' => 'user@example.com',
			'password' => Hash::make('password'), 
		]);
		// Générer 10 utilisateurs fictifs avec la factory 
		User::factory(10)->create();
        // Exemple : appeler d’autres seeders
        // $this->call(UserSeeder::class);
    }
}
