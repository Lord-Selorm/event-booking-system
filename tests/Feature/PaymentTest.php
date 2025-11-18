<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Enums\UserRole;
use App\Models\Booking;
use App\Models\Event;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    private $customer;
    private $organizer;
    private $event;
    private $ticket;
    private $booking;

    protected function setUp(): void
    {
        parent::setUp();

        // Create a customer
        $this->customer = User::factory()->create([
            'role' => UserRole::CUSTOMER->value
        ]);

        // Create an organizer
        $this->organizer = User::factory()->create([
            'role' => UserRole::ORGANIZER->value
        ]);

        // Create an event
        $this->event = Event::factory()->create([
            'organizer_id' => $this->organizer->id,
            'status' => 'published',
        ]);

        // Create a ticket for the event
        $this->ticket = Ticket::factory()->create([
            'event_id' => $this->event->id,
            'quantity' => 100,
            'available_quantity' => 100,
            'price' => 50.00
        ]);

        // Create a booking for the ticket
        $this->booking = Booking::factory()->create([
            'user_id' => $this->customer->id,
            'ticket_id' => $this->ticket->id,
            'quantity' => 2,
            'total_price' => 100.00,
            'status' => BookingStatus::PENDING->value
        ]);
    }

    /** @test */
    public function customer_can_pay_for_booking()
    {
        // Act as the customer
        $response = $this->actingAs($this->customer)
            ->postJson("/api/bookings/{$this->booking->id}/payment", [
                'payment_method_id' => 'pm_test_' . $this->faker->uuid,
                'amount' => 100.00,
                'currency' => 'USD',
                'description' => 'Test payment'
            ]);

        // Assert the response
        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'data' => [
                    'payment_id',
                    'status',
                    'amount_paid',
                    'currency',
                    'booking_status'
                ]
            ]);

        // Assert the booking status was updated
        $this->assertDatabaseHas('bookings', [
            'id' => $this->booking->id,
            'status' => BookingStatus::CONFIRMED->value,
            'payment_id' => $response->json('data.payment_id')
        ]);

        // Assert the payment was created
        $this->assertDatabaseHas('payments', [
            'id' => $response->json('data.payment_id'),
            'user_id' => $this->customer->id,
            'booking_id' => $this->booking->id,
            'amount' => 100.00,
            'status' => 'succeeded'
        ]);
    }

    /** @test */
    public function customer_can_view_their_payment()
    {
        // First create a payment
        $payment = $this->booking->payment()->create([
            'user_id' => $this->customer->id,
            'amount' => 100.00,
            'currency' => 'USD',
            'payment_method' => 'stripe',
            'transaction_id' => 'pm_test_' . $this->faker->uuid,
            'status' => 'succeeded',
            'metadata' => [
                'description' => 'Test payment'
            ]
        ]);

        // Act as the customer and view the payment
        $response = $this->actingAs($this->customer)
            ->getJson("/api/payments/{$payment->id}");

        // Assert the response
        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id' => $payment->id,
                    'amount' => '100.00',
                    'status' => 'succeeded'
                ]
            ]);
    }

    /** @test */
    public function cannot_view_other_users_payments()
    {
        // Create another customer
        $anotherCustomer = User::factory()->create([
            'role' => UserRole::CUSTOMER->value
        ]);

        // Create a payment for the first customer
        $payment = $this->booking->payment()->create([
            'user_id' => $this->customer->id,
            'amount' => 100.00,
            'currency' => 'USD',
            'payment_method' => 'stripe',
            'transaction_id' => 'pm_test_' . $this->faker->uuid,
            'status' => 'succeeded'
        ]);

        // Try to access the payment as another customer
        $response = $this->actingAs($anotherCustomer)
            ->getJson("/api/payments/{$payment->id}");

        // Should be forbidden
        $response->assertStatus(403);
    }

    /** @test */
    public function cannot_pay_for_nonexistent_booking()
    {
        $response = $this->actingAs($this->customer)
            ->postJson("/api/bookings/9999/payment", [
                'payment_method_id' => 'pm_test_' . $this->faker->uuid,
                'amount' => 100.00,
                'currency' => 'USD'
            ]);

        $response->assertStatus(404);
    }

    /** @test */
    public function cannot_pay_for_others_bookings()
    {
        // Create another customer
        $anotherCustomer = User::factory()->create([
            'role' => UserRole::CUSTOMER->value
        ]);

        // Try to pay for the first customer's booking
        $response = $this->actingAs($anotherCustomer)
            ->postJson("/api/bookings/{$this->booking->id}/payment", [
                'payment_method_id' => 'pm_test_' . $this->faker->uuid,
                'amount' => 100.00,
                'currency' => 'USD'
            ]);

        // Should be forbidden
        $response->assertStatus(403);
    }
}
