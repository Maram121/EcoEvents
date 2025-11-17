<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UsersSeeder::class,        // Must run FIRST to create users
            // CategoriesTableSeeder::class, // Run before events if events have category_id
            EventSeeder::class,  // Runs after users are created
            RegistrationSeeder::class, // Runs after users and events
            // Add other seeders...
        ]);
    }
}