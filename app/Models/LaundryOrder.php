<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LaundryOrder extends Model
{
    use HasFactory;
    protected $fillable = [
        'order_number',
        'guest_id',
        'booking_id',
        'room_id',
        'items',
        'total_amount',
        'status',
        'pickup_time',
        'delivery_time',
    ];

    protected $casts = [
        'items' => 'array',
        'total_amount' => 'decimal:2',
        'pickup_time' => 'datetime',
        'delivery_time' => 'datetime',
    ];

    protected static function booted()
    {
        static::creating(function ($order) {
            if (empty($order->order_number)) {
                $order->order_number = 'LO-' . strtoupper(Str::random(8));
            }
        });
    }

    /**
     * Get the guest that owns the laundry order.
     */
    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class);
    }

    /**
     * Get the booking that owns the laundry order.
     */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    /**
     * Get the room that owns the laundry order.
     */
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    /**
     * Scope for orders in progress.
     */
    public function scopeInProgress($query)
    {
        return $query->whereIn('status', ['received', 'washing', 'drying', 'ironing']);
    }
}
