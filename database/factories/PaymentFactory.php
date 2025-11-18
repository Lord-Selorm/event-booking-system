<?php

namespace Database\Factories;

use App\Enums\PaymentStatus;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentFactory extends Factory
{
    public function definition(): array
    {
        $booking = Booking::factory()->create();
        
        return [
            'amount' => $booking->ticket->price * $booking->quantity,
            'status' => fake()->randomElement(PaymentStatus::cases()),
            'booking_id' => $booking->id,
            'user_id' => $booking->user_id,
        ];
    }
}