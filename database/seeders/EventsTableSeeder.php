<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class EventsTableSeeder extends Seeder
{
    public function run(): void
    {
        // Get organizer users
        $organizers = User::where('role', 'organizer')->get();
        
        // If no organizers exist, create one or use admin
        if ($organizers->isEmpty()) {
            $organizer = User::where('role', 'admin')->first();
            if (!$organizer) {
                $this->command->error('No users found! Please run UsersSeeder first.');
                return;
            }
        } else {
            $organizer = $organizers->first();
        }

        $events = [
            [
                'title' => 'Nettoyage Collaboratif des Plages de Sousse',
                'description' => 'Rejoignez-nous pour une matinée de nettoyage des plages de Sousse. Ensemble, nous pouvons préserver la beauté de notre littoral et protéger la vie marine.',
                'date' => Carbon::now()->addDays(5),
                'location' => 'Plage de Boujaafar, Sousse',
                'capacity' => 80,
                'status' => 'published',
                'image' => 'events/beach-cleanup.jpg',
                'category_id' => 1,
            ],
            [
                'title' => 'Atelier de Recyclage Créatif',
                'description' => 'Apprenez à transformer vos déchets en œuvres d\'art et objets utiles. Un atelier ludique pour toute la famille.',
                'date' => Carbon::now()->addDays(10),
                'location' => 'Centre Culturel, Tunis',
                'capacity' => 30,
                'status' => 'published',
                'image' => 'events/recycling-workshop.jpg',
                'category_id' => 2,
            ],
            [
                'title' => 'Plantation d\'Arbres Urbains',
                'description' => 'Contribuez à verdir notre ville en plantant des arbres dans les espaces publics. Chaque arbre planté est un pas vers un environnement plus sain.',
                'date' => Carbon::now()->addDays(15),
                'location' => 'Parc du Belvédère, Tunis',
                'capacity' => 50,
                'status' => 'published',
                'image' => 'events/tree-planting.jpg',
                'category_id' => 3,
            ],
            [
                'title' => 'Conférence sur le Développement Durable',
                'description' => 'Échange avec des experts sur les enjeux environnementaux et les solutions durables pour notre avenir.',
                'date' => Carbon::now()->addDays(20),
                'location' => 'Université de Carthage',
                'capacity' => 100,
                'status' => 'published',
                'image' => 'events/sustainability-conference.jpg',
                'category_id' => 4,
            ],
            [
                'title' => 'Marche Écologique dans la Médina',
                'description' => 'Découverte écologique de la Médina de Tunis avec sensibilisation à la préservation du patrimoine et de l\'environnement.',
                'date' => Carbon::now()->addDays(8),
                'location' => 'Médina de Tunis',
                'capacity' => 40,
                'status' => 'published',
                'image' => 'events/eco-walk.jpg',
                'category_id' => 5,
            ]
        ];

        foreach ($events as $eventData) {
            // Use the organizer user
            Event::create(array_merge($eventData, [
                'user_id' => $organizer->id,
            ]));
        }

        $this->command->info('✅ Events seeded successfully!');
    }
}