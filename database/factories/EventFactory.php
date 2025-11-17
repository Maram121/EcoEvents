<?php

namespace Database\Factories;

use App\Models\Event;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Carbon\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Event>
 */
class EventFactory extends Factory
{
    protected $model = Event::class;

    public function definition(): array
    {
        return [
            'title' => fake()->sentence(),
            'description' => fake()->paragraph(),
            'date' => Carbon::now()->addDays(rand(1, 30)),
            'location' => fake()->city(),
            'capacity' => fake()->numberBetween(10, 100),
            'category_id' => Category::factory(),
            'user_id' => User::factory(),
            'status' => 'published',
            'image' => null,
        ];
    }
}
