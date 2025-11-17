<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Event;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
   public function test_authenticated_user_can_only_see_published_events()
{
    // Crée un utilisateur (organisateur ou rôle approprié)
    $user = User::factory()->create();

    // Crée un événement publié et un événement en attente
    $published = Event::factory()->create(['status' => 'published']);
    $pending = Event::factory()->create(['status' => 'pending']);

    // Simule un utilisateur connecté
    $response = $this->actingAs($user)->get('/events');

    $response->assertStatus(200);
    $response->assertViewIs('events.index');
    $response->assertSee($published->title);
    $response->assertDontSee($pending->title);
}


    /** @test */
    public function organizer_can_create_event()
    {
        $organizer = User::factory()->create(['role' => 'organizer']);
        $category = Category::factory()->create(['is_active' => true]);

        $data = [
            'title' => 'Test Event',
            'description' => 'Event for testing',
            'date' => now()->addDays(5),
            'location' => 'Tunis',
            'capacity' => 50,
            'category_id' => $category->id,
        ];

        $response = $this->actingAs($organizer)->post('/events', $data);

        $response->assertRedirect('/events');
        $this->assertDatabaseHas('events', [
            'title' => 'Test Event',
            'user_id' => $organizer->id,
            'status' => 'pending',
        ]);
    }

    /** @test */
    public function admin_can_publish_event_immediately()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::factory()->create(['is_active' => true]);

        $data = [
            'title' => 'Admin Event',
            'description' => 'Created by admin',
            'date' => now()->addDays(3),
            'location' => 'Paris',
            'capacity' => 100,
            'category_id' => $category->id,
        ];

        $response = $this->actingAs($admin)->post('/events', $data);

        $response->assertRedirect('/events');
        $this->assertDatabaseHas('events', [
            'title' => 'Admin Event',
            'status' => 'published',
        ]);
    }

    /** @test */
    public function organizer_cannot_delete_event_of_another_user()
    {
        $organizer1 = User::factory()->create(['role' => 'organizer']);
        $organizer2 = User::factory()->create(['role' => 'organizer']);

        $event = Event::factory()->create(['user_id' => $organizer2->id]);

        $response = $this->actingAs($organizer1)->delete("/events/{$event->id}");
        $response->assertStatus(403);
    }

    /** @test */
    public function admin_can_delete_any_event()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $event = Event::factory()->create();

        $response = $this->actingAs($admin)->delete("/events/{$event->id}");

        $response->assertRedirect('/events');
        $this->assertDatabaseMissing('events', ['id' => $event->id]);
    }
}
