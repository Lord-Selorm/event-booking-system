<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Ticket;
use App\Models\User;
use App\Http\Requests\StoreBookingRequest;
use App\Http\Requests\UpdateBookingRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BookingController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }
        
        // Get the user's bookings with relationships
        $bookings = Booking::where('user_id', $user->id)
            ->with(['ticket.event'])
            ->get();
        
        return response()->json(['data' => $bookings]);
    }

    public function store(StoreBookingRequest $request, Ticket $ticket): JsonResponse
    {
        $validated = $request->validated();
        
        try {
            DB::beginTransaction();

            if ($ticket->available_quantity < $validated['quantity']) {
                return response()->json([
                    'message' => 'Not enough tickets available',
                    'available' => $ticket->available_quantity
                ], 422);
            }

            $booking = new Booking();
            $booking->user_id = auth()->id();
            $booking->ticket_id = $ticket->id;
            $booking->quantity = $validated['quantity'];
            $booking->total_price = $ticket->price * $validated['quantity'];
            $booking->status = \App\Enums\BookingStatus::PENDING;
            $booking->save();

            // Update available quantity using query builder
            $ticket->update([
                'available_quantity' => $ticket->available_quantity - $validated['quantity']
            ]);

            $booking->load('ticket.event');

            DB::commit();

            return response()->json([
                'message' => 'Booking created successfully',
                'data' => $booking
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Booking creation failed: ' . $e->getMessage());
            
            return response()->json([
                'message' => 'Failed to create booking',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    public function show(Booking $booking): JsonResponse
    {
        $this->authorize('view', $booking);
        
        $booking->load('ticket.event', 'payment');
        return response()->json(['data' => $booking]);
    }

    public function update(UpdateBookingRequest $request, Booking $booking): JsonResponse
    {
        $this->authorize('update', $booking);
        
        $validated = $request->validated();
        
        try {
            DB::beginTransaction();
            
            // Handle status updates
            if (isset($validated['status'])) {
                $booking->status = $validated['status'];
                $booking->save();
            }
            
            DB::commit();
            
            return response()->json([
                'message' => 'Booking updated successfully',
                'data' => $booking->fresh()
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Booking update failed: ' . $e->getMessage());
            
            return response()->json([
                'message' => 'Failed to update booking',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    public function cancel(Booking $booking): JsonResponse
    {
        $this->authorize('cancel', $booking);
        
        try {
            DB::beginTransaction();
            
            // Update booking status
            $booking->status = \App\Enums\BookingStatus::CANCELLED;
            $booking->save();
            
            // Return ticket quantity
            $ticket = $booking->ticket;
            $ticket->update([
                'available_quantity' => $ticket->available_quantity + $booking->quantity
            ]);
            
            // Process refund if payment was made
            if ($booking->payment) {
                // Add refund logic here
            }
            
            DB::commit();
            
            return response()->json([
                'message' => 'Booking cancelled successfully'
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Booking cancellation failed: ' . $e->getMessage());
            
            return response()->json([
                'message' => 'Failed to cancel booking',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }
}