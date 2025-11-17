<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Event;
use App\Models\User;
use App\Models\Category;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        // Create a category if none exists
        $category = Category::firstOrCreate([
            'name' => 'Écologie',
        ], [
            'description' => 'Événements écologiques',
            'color' => '#7CB342',
            'icon' => '🌱',
            'is_active' => true,
        ]);

        // Get a user
        $user = User::first();

        $events = [
            [
                'title' => 'Nettoyage des Plages',
                'description' => 'Rejoignez-nous pour nettoyer les côtes et sensibiliser à la pollution marine.',
                'date' => now()->addDays(7),
                'location' => 'Plage de Sidi Bou Said',
                'capacity' => 50,
                'status' => 'published', // Changed from 'approved'
                'user_id' => $user->id,
                'category_id' => $category->id,
            ],
            [
                'title' => 'Conférence sur le Climat',
                'description' => 'Échanges avec des experts sur les enjeux climatiques actuels et futurs.',
                'date' => now()->addDays(14),
                'location' => 'Centre Culturel Tunis',
                'capacity' => 100,
                'status' => 'published', // Changed from 'approved'
                'user_id' => $user->id,
                'category_id' => $category->id,
            ],
            [
                'title' => 'Plantation d\'Arbres',
                'description' => 'Participez à la reforestation urbaine et contribuez à améliorer la qualité de l\'air.',
                'date' => now()->addDays(21),
                'location' => 'Parc du Belvédère',
                'capacity' => 30,
                'status' => 'published', // Changed from 'approved'
                'user_id' => $user->id,
                'category_id' => $category->id,
            ],
        ];

        foreach ($events as $eventData) {
            Event::firstOrCreate(
                ['title' => $eventData['title']],
                $eventData
            );
        }

        $this->command->info('Events seeded successfully!');
    }
}