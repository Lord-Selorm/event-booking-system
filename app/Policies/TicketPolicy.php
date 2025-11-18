<?php

namespace App\Policies;

use App\Models\Ticket;
use App\Models\User;

class TicketPolicy
{
    public function viewAny(User $user)
    {
        return in_array($user->role, ['admin', 'organizer', 'customer']);
    }

    public function view(User $user, Ticket $ticket)
    {
        if ($user->role === 'admin') return true;
        if ($user->role === 'organizer' && $ticket->event->created_by === $user->id) return true;
        if ($user->role === 'customer') {
            return $ticket->bookings()->where('user_id', $user->id)->exists();
        }
        return false;
    }

    public function create(User $user)
    {
        return in_array($user->role, ['admin', 'organizer']);
    }

    public function update(User $user, Ticket $ticket)
    {
        return $user->role === 'admin' || $ticket->event->created_by === $user->id;
    }

    public function delete(User $user, Ticket $ticket)
    {
        return $user->role === 'admin' || $ticket->event->created_by === $user->id;
    }
}