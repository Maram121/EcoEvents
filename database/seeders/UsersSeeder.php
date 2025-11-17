<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB; // Add this line


class UsersSeeder extends Seeder
{
    public function run(): void
    {
        // Clear existing users
        User::query()->delete();
    
    // Reset auto-increment
    DB::statement('ALTER TABLE users AUTO_INCREMENT = 1;');


        // 1. ADMINISTRATEUR
        User::create([
            'name' => 'Admin EcoEvents',
            'email' => 'admin@ecoevents.com',
            'email_verified_at' => now(),
            'password' => Hash::make('Admin123!'),
            'role' => 'admin',
            'remember_token' => Str::random(10),
        ]);

        // 2. ORGANISATEURS (multiple organizers)
        $organizers = [
            [
                'name' => 'Marie Organisatrice',
                'email' => 'organizer1@ecoevents.com',
                'email_verified_at' => now(),
                'password' => Hash::make('Organizer123!'),
                'role' => 'organizer',
                'remember_token' => Str::random(10),
            ],
            [
                'name' => 'Pierre Martin',
                'email' => 'organizer2@ecoevents.com',
                'email_verified_at' => now(),
                'password' => Hash::make('Organizer123!'),
                'role' => 'organizer',
                'remember_token' => Str::random(10),
            ],
            [
                'name' => 'Sophie Laurent',
                'email' => 'organizer3@ecoevents.com',
                'email_verified_at' => now(),
                'password' => Hash::make('Organizer123!'),
                'role' => 'organizer',
                'remember_token' => Str::random(10),
            ]
        ];

        foreach ($organizers as $organizer) {
            User::create($organizer);
        }

        // 3. PARTICIPANTS
        $participants = [
            [
                'name' => 'Jean Participant',
                'email' => 'participant1@ecoevents.com',
                'email_verified_at' => now(),
                'password' => Hash::make('Participant123!'),
                'role' => 'participant',
                'remember_token' => Str::random(10),
            ],
            [
                'name' => 'Alice Dubois',
                'email' => 'participant2@ecoevents.com',
                'email_verified_at' => now(),
                'password' => Hash::make('Participant123!'),
                'role' => 'participant',
                'remember_token' => Str::random(10),
            ],
            [
                'name' => 'Thomas Bernard',
                'email' => 'participant3@ecoevents.com',
                'email_verified_at' => now(),
                'password' => Hash::make('Participant123!'),
                'role' => 'participant',
                'remember_token' => Str::random(10),
            ]
        ];

        foreach ($participants as $participant) {
            User::create($participant);
        }

        $this->command->info('✅ Users seeded successfully!');
        $this->command->info('👑 Admin: admin@ecoevents.com / Admin123!');
        $this->command->info('🎯 Organizers: organizer@ecoevents.com / Organizer123!');
        $this->command->info('👤 Participants: participant@ecoevents.com / Participant123!');
    }
}