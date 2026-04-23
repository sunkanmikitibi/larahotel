<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FoodOrder extends Model
{
    use HasFactory;
    protected $fillable = [
        'order_number',
        'guest_id',
        'booking_id',
        'room_id',
        'items',
        'total_amount',
        'order_type',
        'status',
        'special_instructions',
    ];

    protected $casts = [
        'items' => 'array',
        'total_amount' => 'decimal:2',
    ];

    protected static function booted()
    {
        static::creating(function ($order) {
            if (empty($order->order_number)) {
                $order->order_number = 'FO-' . strtoupper(Str::random(8));
            }
        });
    }

    /**
     * Get the guest that owns the food order.
     */
    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class);
    }

    /**
     * Get the booking that owns the food order.
     */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    /**
     * Get the room that owns the food order.
     */
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    /**
     * Scope for room service orders.
     */
    public function scopeRoomService($query)
    {
        return $query->where('order_type', 'room_service');
    }

    /**
     * Scope for restaurant orders.
     */
    public function scopeRestaurant($query)
    {
        return $query->where('order_type', 'restaurant');
    }

    /**
     * Scope for pending orders.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }
}
