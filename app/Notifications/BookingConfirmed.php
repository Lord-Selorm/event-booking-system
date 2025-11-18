<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingConfirmed extends Notification implements ShouldQueue
{
    use Queueable;

    protected $booking;

    public function __construct(Booking $booking)
    {
        $this->booking = $booking;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Your Booking is Confirmed!')
            ->line('Thank you for your booking!')
            ->line('Booking Details:')
            ->line('Event: ' . $this->booking->ticket->event->title)
            ->line('Ticket Type: ' . $this->booking->ticket->name)
            ->line('Quantity: ' . $this->booking->quantity)
            ->line('Total Amount: ' . $this->booking->total_price . ' ' . $this->booking->payment->currency)
            ->action('View Booking', url('/bookings/' . $this->booking->id))
            ->line('Thank you for using our service!');
    }

    public function toArray($notifiable)
    {
        return [
            'booking_id' => $this->booking->id,
            'event_title' => $this->booking->ticket->event->title,
            'amount' => $this->booking->total_price,
            'currency' => $this->booking->payment->currency,
        ];
    }
}