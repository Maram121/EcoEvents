<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tags = [
            [
                'name' => 'Écologie',
                'slug' => 'ecologie',
                'color' => '#4CAF50',
                'is_active' => true,
            ],
            [
                'name' => 'Environnement',
                'slug' => 'environnement',
                'color' => '#2196F3',
                'is_active' => true,
            ],
            [
                'name' => 'Développement Durable',
                'slug' => 'developpement-durable',
                'color' => '#FF9800',
                'is_active' => true,
            ],
            [
                'name' => 'Énergie Verte',
                'slug' => 'energie-verte',
                'color' => '#9C27B0',
                'is_active' => true,
            ],
            [
                'name' => 'Recyclage',
                'slug' => 'recyclage',
                'color' => '#607D8B',
                'is_active' => true,
            ],
            [
                'name' => 'Biodiversité',
                'slug' => 'biodiversite',
                'color' => '#795548',
                'is_active' => true,
            ],
            [
                'name' => 'Climat',
                'slug' => 'climat',
                'color' => '#E91E63',
                'is_active' => true,
            ],
            [
                'name' => 'Éducation',
                'slug' => 'education',
                'color' => '#00BCD4',
                'is_active' => true,
            ],
            [
                'name' => 'Sensibilisation',
                'slug' => 'sensibilisation',
                'color' => '#8BC34A',
                'is_active' => true,
            ],
            [
                'name' => 'Innovation',
                'slug' => 'innovation',
                'color' => '#FF5722',
                'is_active' => true,
            ],
        ];

        foreach ($tags as $tag) {
            Tag::create($tag);
        }
    }
}
