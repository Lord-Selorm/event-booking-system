<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Enums\Role;
use App\Models\Event;
use App\Models\Ticket;
use App\Models\TicketType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $event;
    protected $ticketType;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->user = User::factory()->create(['role' => Role::CUSTOMER]);
        $this->event = Event::factory()->create([
            'capacity' => 100,
            'start_date' => now()->addWeek(),
            'end_date' => now()->addWeeks(2)
        ]);
        
        $this->ticketType = TicketType::factory()->create([
            'event_id' => $this->event->id,
            'price' => 100.00,
            'quantity_available' => 50
        ]);
    }

    public function test_user_can_book_tickets()
    {
        $this->actingAs($this->user);
        
        $response = $this->postJson('/api/bookings', [
            'event_id' => $this->event->id,
            'tickets' => [
                [
                    'ticket_type_id' => $this->ticketType->id,
                    'quantity' => 2
                ]
            ]
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'data' => [
                    'id', 'user_id', 'event_id', 'status', 'total_amount',
                    'tickets' => [
                        '*' => ['id', 'ticket_type_id', 'quantity', 'unit_price', 'total_price']
                    ]
                ]
            ]);

        $this->assertDatabaseHas('bookings', [
            'user_id' => $this->user->id,
            'event_id' => $this->event->id,
            'status' => BookingStatus::PENDING->value,
            'total_amount' => 200.00
        ]);
    }

    public function test_booking_requires_authentication()
    {
        $response = $this->postJson('/api/bookings', [
            'event_id' => $this->event->id,
            'tickets' => [
                [
                    'ticket_type_id' => $this->ticketType->id,
                    'quantity' => 1
                ]
            ]
        ]);

        $response->assertStatus(401);
    }

    public function test_cannot_book_more_tickets_than_available()
    {
        $this->actingAs($this->user);
        
        $response = $this->postJson('/api/bookings', [
            'event_id' => $this->event->id,
            'tickets' => [
                [
                    'ticket_type_id' => $this->ticketType->id,
                    'quantity' => 1000 // More than available
                ]
            ]
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['tickets.0.quantity']);
    }

    public function test_can_view_own_bookings()
    {
        $this->actingAs($this->user);
        
        // Create a booking first
        $this->postJson('/api/bookings', [
            'event_id' => $this->event->id,
            'tickets' => [
                [
                    'ticket_type_id' => $this->ticketType->id,
                    'quantity' => 1
                ]
            ]
        ]);

        $response = $this->getJson('/api/bookings');
        
        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'event_id', 'status', 'total_amount', 'created_at']
                ]
            ]);
    }

    public function test_can_cancel_booking()
    {
        $this->actingAs($this->user);
        
        // Create a booking
        $bookingResponse = $this->postJson('/api/bookings', [
            'event_id' => $this->event->id,
            'tickets' => [
                [
                    'ticket_type_id' => $this->ticketType->id,
                    'quantity' => 1
                ]
            ]
        ]);
        
        $bookingId = $bookingResponse->json('data.id');
        
        $response = $this->putJson("/api/bookings/{$bookingId}/cancel");
        
        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'status' => BookingStatus::CANCELLED->value
                ]
            ]);
    }
}
