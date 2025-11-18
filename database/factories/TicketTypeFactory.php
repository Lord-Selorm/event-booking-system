<?php

namespace Database\Factories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

class TicketTypeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'event_id' => Event::factory(),
            'name' => $this->faker->words(3, true) . ' Ticket',
            'description' => $this->faker->sentence(),
            'price' => $this->faker->randomFloat(2, 10, 500),
            'quantity_available' => $this->faker->numberBetween(10, 1000),
            'max_per_order' => $this->faker->numberBetween(1, 10),
            'sales_start_date' => now()->subDays(7),
            'sales_end_date' => now()->addMonths(3),
            'is_active' => true,
        ];
    }

    /**
     * Indicate that the ticket type is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }

    /**
     * Set the event for the ticket type.
     */
    public function forEvent(Event $event): static
    {
        return $this->state(fn (array $attributes) => [
            'event_id' => $event->id,
        ]);
    }
}
