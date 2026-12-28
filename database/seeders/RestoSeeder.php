<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Dish;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class RestoSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Comptes démo
        User::updateOrCreate(
            ['email' => 'admin@restoapp.local'],
            [
                'name' => 'Admin RestoApp',
                'password' => Hash::make('Admin123!'),
                'role' => 'admin',
                'phone' => '0600000001',
                'address' => 'Centre-ville, Tanger',
            ]
        );

        User::updateOrCreate(
            ['email' => 'client@restoapp.local'],
            [
                'name' => 'Client Démo',
                'password' => Hash::make('Client123!'),
                'role' => 'client',
                'phone' => '0600000002',
                'address' => 'Malabata, Tanger',
            ]
        );

        // 2. Catégories
        $categoriesData = ['Entrées', 'Plats', 'Desserts', 'Boissons'];
        $categories = [];

        foreach ($categoriesData as $name) {
            $categories[$name] = Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'is_active' => true]
            );
        }

        // 3. 15 plats
        $dishes = [
            ['Entrées', 'Salade Marocaine', 'Tomates, oignons, concombre, huile d\'olive', 32.00, 10],
            ['Entrées', 'Briouates au Fromage', 'Feuilles de brick croustillantes', 38.00, 12],
            ['Entrées', 'Soupe Harira', 'Soupe traditionnelle aux lentilles et tomates', 28.00, 10],
            ['Entrées', 'Zaalouk', 'Caviar d\'aubergines grillées', 30.00, 10],

            ['Plats', 'Tajine Poulet Citron', 'Poulet fermier, olives, citron confit', 85.00, 25],
            ['Plats', 'Couscous Royal', 'Semoule, légumes, agneau, merguez', 110.00, 30],
            ['Plats', 'Burger Maison', 'Bœuf haché, cheddar, sauce maison, frites', 75.00, 18],
            ['Plats', 'Pizza Margherita', 'Sauce tomate, mozzarella, basilic', 68.00, 18],
            ['Plats', 'Pâtes Alfredo', 'Tagliatelles, crème, parmesan, poulet', 79.00, 20],
            ['Plats', 'Grillade Mixte', 'Brochettes bœuf, poulet, kefta', 105.00, 25],
            ['Plats', 'Poisson Grillé', 'Filet mariné aux épices, riz', 95.00, 22],

            ['Desserts', 'Tiramisu Classique', 'Mascarpone, café, cacao', 42.00, 8],
            ['Desserts', 'Fondant au Chocolat', 'Cœur coulant chocolat noir', 45.00, 14],

            ['Boissons', 'Jus d\'Orange Frais', 'Pressé minute', 22.00, 5],
            ['Boissons', 'Thé à la Menthe', 'Thé vert, menthe fraîche', 18.00, 5],
        ];

        foreach ($dishes as [$catName, $name, $desc, $price, $prep]) {
            Dish::updateOrCreate(
                ['name' => $name],
                [
                    'category_id' => $categories[$catName]->id,
                    'description' => $desc,
                    'ingredients' => $desc,
                    'price' => $price,
                    'prep_minutes' => $prep,
                    'is_available' => true,
                ]
            );
        }
    }
}