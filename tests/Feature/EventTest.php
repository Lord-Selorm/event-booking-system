<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;
    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['role' => Role::ADMIN]);
        $this->user = User::factory()->create();
    }

    public function test_admin_can_create_event()
    {
        $this->actingAs($this->admin);
        
        $response = $this->postJson('/api/admin/events', [
            'title' => 'Test Event',
            'description' => 'This is a test event',
            'start_date' => now()->addDays(7)->toDateTimeString(),
            'end_date' => now()->addDays(8)->toDateTimeString(),
            'location' => 'Test Location',
            'capacity' => 100,
            'price' => 50.00,
            'is_online' => false,
            'status' => 'published'
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'data' => [
                    'id', 'title', 'description', 'start_date', 'end_date', 
                    'location', 'capacity', 'available_tickets', 'price', 'is_online', 'status'
                ]
            ]);

        $this->assertDatabaseHas('events', ['title' => 'Test Event']);
    }

    public function test_regular_user_cannot_create_event()
    {
        $this->actingAs($this->user);
        
        $response = $this->postJson('/api/admin/events', [
            'title' => 'Test Event',
            'description' => 'Unauthorized event',
            'start_date' => now()->addDays(7),
            'end_date' => now()->addDays(8),
            'location' => 'Test Location',
            'capacity' => 100,
            'price' => 50.00
        ]);

        $response->assertStatus(403);
    }

    public function test_validation_fails_with_invalid_data()
    {
        $this->actingAs($this->admin);
        
        $response = $this->postJson('/api/admin/events', [
            'title' => '', // Required
            'description' => '', // Required
            'start_date' => 'invalid-date', // Must be a valid date
            'end_date' => now()->subDay(), // Must be after start_date
            'capacity' => 'not-a-number', // Must be a number
            'price' => 'not-a-number' // Must be a number
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors([
                'title', 'description', 'start_date', 'end_date', 'capacity', 'price'
            ]);
    }

    public function test_can_list_events()
    {
        // Create 3 published events
        $events = Event::factory()
            ->count(3)
            ->published()
            ->create();
        
        $response = $this->getJson('/api/events');
        
        $response->assertStatus(200)
            ->assertJsonCount(3, 'data')
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id', 'title', 'description', 'start_date', 'end_date', 
                        'location', 'capacity', 'available_tickets', 'price', 'is_online', 'status'
                    ]
                ]
            ]);
    }

    public function test_can_view_single_event()
    {
        $event = Event::factory()->published()->create();
        
        $response = $this->getJson("/api/events/{$event->id}");
        
        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id' => $event->id,
                    'title' => $event->title
                ]
            ]);
    }

    public function test_can_update_event()
    {
        $this->actingAs($this->admin);
        $event = Event::factory()->create();
        
        $response = $this->putJson("/api/admin/events/{$event->id}", [
            'title' => 'Updated Event Title',
            'description' => $event->description,
            'start_date' => $event->start_date,
            'end_date' => $event->end_date,
            'location' => $event->location,
            'capacity' => $event->capacity,
            'price' => $event->price,
            'is_online' => $event->is_online,
            'status' => $event->status
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'title' => 'Updated Event Title'
                ]
            ]);
            
        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'title' => 'Updated Event Title'
        ]);
    }

    public function test_can_delete_event()
    {
        $this->actingAs($this->admin);
        $event = Event::factory()->create();
        
        $response = $this->deleteJson("/api/admin/events/{$event->id}");
        
        $response->assertStatus(204);
        $this->assertDatabaseMissing('events', ['id' => $event->id]);
    }
}