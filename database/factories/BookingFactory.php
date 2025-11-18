<?php

namespace Database\Factories;

use App\Enums\BookingStatus;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookingFactory extends Factory
{
    public function definition(): array
    {
        $ticket = Ticket::factory()->create();
    $quantity = $this->faker->numberBetween(1, 5);
        return [
             'user_id' => User::factory(),
        'ticket_id' => $ticket,
        'quantity' => $quantity,
        'total_price' => $ticket->price * $quantity,
        'status' => $this->faker->randomElement(['pending', 'confirmed', 'cancelled']),
        ];
    }
}