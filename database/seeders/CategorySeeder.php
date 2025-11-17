<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            [
                'name' => 'Écologie',
                'description' => 'Événements liés à la protection de l\'environnement',
                'color' => '#4CAF50',
                'icon' => '🌱',
                'is_active' => true
            ],
            [
                'name' => 'Recyclage',
                'description' => 'Ateliers et initiatives de recyclage',
                'color' => '#2196F3',
                'icon' => '♻️',
                'is_active' => true
            ],
            [
                'name' => 'Énergie verte',
                'description' => 'Événements sur les énergies renouvelables',
                'color' => '#FFC107',
                'icon' => '☀️',
                'is_active' => true
            ],
            [
                'name' => 'Mobilité durable',
                'description' => 'Transport écologique et mobilité verte',
                'color' => '#9C27B0',
                'icon' => '🚲',
                'is_active' => true
            ]
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        $this->command->info('✅ 4 catégories créées avec succès !');
    }
}