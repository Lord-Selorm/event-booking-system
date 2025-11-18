<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Event;
use App\Models\Payment;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create 2 admins
        User::factory()
            ->count(2)
            ->admin()
            ->create();

        // Create 3 organizers
        $organizers = User::factory()
            ->count(3)
            ->organizer()
            ->create();

        // Create 10 customers
        $customers = User::factory()
            ->count(10)
            ->customer()
            ->create();

        // Create 5 events (each by a different organizer)
        $events = collect();
        foreach ($organizers as $organizer) {
            $events = $events->merge(
                Event::factory()
                    ->count(2)
                    ->create(['created_by' => $organizer->id])
            );
        }

        // Create 15 tickets (3 per event)
        $tickets = collect();
        foreach ($events as $event) {
            $tickets = $tickets->merge(
                Ticket::factory()
                    ->count(3)
                    ->create(['event_id' => $event->id])
            );
        }

        // Create 20 bookings
        $bookings = collect();
        foreach (range(1, 20) as $i) {
            $bookings->push(
                Booking::factory()
                    ->create([
                        'user_id' => $customers->random()->id,
                        'ticket_id' => $tickets->random()->id,
                    ])
            );
        }

        // Create payments for each booking
        foreach ($bookings as $booking) {
            Payment::factory()
                ->create([
                    'booking_id' => $booking->id,
                    'user_id' => $booking->user_id,
                    'amount' => $booking->ticket->price * $booking->quantity,
                ]);
        }
    }
}