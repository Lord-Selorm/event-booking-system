<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index(Event $event)
    {
        $this->authorize('view', $event);
        
        return response()->json(
            $event->tickets()->latest()->paginate(10)
        );
    }

    public function store(Request $request, Event $event)
    {
        $this->authorize('update', $event);

        $validated = $request->validate([
            'type' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:1',
            'description' => 'nullable|string',
        ]);

        $ticket = $event->tickets()->create($validated);

        return response()->json($ticket, 201);
    }

    public function show(Event $event, Ticket $ticket)
    {
        $this->authorize('view', $ticket);
        return response()->json($ticket);
    }

    public function update(Request $request, Event $event, Ticket $ticket)
    {
        $this->authorize('update', $ticket);

        $validated = $request->validate([
            'type' => 'sometimes|string|max:255',
            'price' => 'sometimes|numeric|min:0',
            'quantity' => 'sometimes|integer|min:1',
            'description' => 'nullable|string',
        ]);

        $ticket->update($validated);

        return response()->json($ticket);
    }

    public function destroy(Event $event, Ticket $ticket)
    {
        $this->authorize('delete', $ticket);
        
        if ($ticket->bookings()->exists()) {
            return response()->json([
                'message' => 'Cannot delete ticket with existing bookings'
            ], 422);
        }

        $ticket->delete();
        return response()->json(null, 204);
    }
}