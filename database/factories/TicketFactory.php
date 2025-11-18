<?php

namespace Database\Factories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

class TicketFactory extends Factory
{
    public function definition(): array
    {
        return [

        'name' => fake()->words(2, true) . ' Ticket',
        'type' => fake()->randomElement(['General', 'VIP', 'Premium', 'Early Bird']),
        'description' => fake()->sentence(),
        'price' => fake()->randomFloat(2, 10, 1000),
        'quantity' => fake()->numberBetween(10, 100),
        'available_quantity' => fn (array $attributes) => $attributes['quantity'],
        'max_per_user' => fake()->numberBetween(1, 5),
        'event_id' => Event::factory(),
        ];
    }
}