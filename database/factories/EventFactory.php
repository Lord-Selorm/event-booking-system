<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class EventFactory extends Factory
{
    protected $model = \App\Models\Event::class;

    public function definition()
    {
        $startDate = now()->addDays(rand(1, 30));
        $endDate = (clone $startDate)->addDays(rand(1, 3));

        $capacity = $this->faker->numberBetween(50, 500);
        
        return [
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'location' => $this->faker->address,
            'capacity' => $capacity,
            'available_tickets' => $capacity, // Set available_tickets to match capacity initially
            'price' => $this->faker->randomFloat(2, 10, 500),
            'is_online' => $this->faker->boolean(20), // 20% chance of being online
            'status' => 'published',
        ];
    }

    // Add any additional states as needed
    public function draft()
    {
        return $this->state([
            'status' => 'draft',
        ]);
    }

    public function published()
    {
        return $this->state([
            'status' => 'published',
        ]);
    }

    public function cancelled()
    {
        return $this->state([
            'status' => 'cancelled',
        ]);
    }
}