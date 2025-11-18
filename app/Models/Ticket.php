<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'price',
        'quantity',
        'event_id',
        'name',           // Added
        'description',    // Added
        'max_per_user',   // Added
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Check if the ticket is available for booking.
     */
    public function isAvailable(int $quantity = 1): bool
    {
        return $this->quantity >= $quantity;
    }

    /**
     * Get the available quantity of the ticket.
     */
    public function availableQuantity(): int
    {
        return $this->quantity - $this->bookings()->sum('quantity');
    }
}