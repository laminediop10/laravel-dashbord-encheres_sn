<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Item;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer quelques catégories
        $electronics = Category::create(['name' => 'Électronique']);
        $vehicles = Category::create(['name' => 'Véhicules']);
        $furniture = Category::create(['name' => 'Meubles']);

        // Récupérer un utilisateur existant (par ex. Admin)
        $user = User::first();

        // Créer des objets fictifs
        Item::create([
            'title' => 'iPhone 14 Pro',
            'description' => 'Smartphone Apple dernière génération',
            'image' => 'iphone.jpg',
            'starting_price' => 800.00,
            'user_id' => $user->id,
            'category_id' => $electronics->id,
        ]);

        Item::create([
            'title' => 'Toyota Corolla 2018',
            'description' => 'Voiture en bon état, faible kilométrage',
            'image' => 'toyota.jpg',
            'starting_price' => 5000.00,
            'user_id' => $user->id,
            'category_id' => $vehicles->id,
        ]);

        Item::create([
            'title' => 'Canapé en cuir',
            'description' => 'Canapé 3 places confortable',
            'image' => 'canape.jpg',
            'starting_price' => 300.00,
            'user_id' => $user->id,
            'category_id' => $furniture->id,
        ]);
    }
}
