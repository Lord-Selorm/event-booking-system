<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'start_date',
        'end_date',
        'location',
        'capacity',
        'available_tickets',
        'price',
        'is_online',
        'status',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'price' => 'decimal:2',
        'capacity' => 'integer',
        'available_tickets' => 'integer',
        'is_online' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($event) {
            if (empty($event->available_tickets)) {
                $event->available_tickets = $event->capacity;
            }
        });

        static::saved(function ($event) {
            Cache::tags(['events'])->flush();
        });

        static::deleted(function ($event) {
            Cache::tags(['events'])->flush();
        });
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function ticketTypes()
    {
        return $this->hasMany(TicketType::class);
    }

    public function isAvailable(): bool
    {
        return $this->available_tickets > 0 && $this->status === 'active';
    }

    public function isSoldOut(): bool
    {
        return $this->available_tickets <= 0;
    }
}