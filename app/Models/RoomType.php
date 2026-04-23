<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RoomType extends Model
{
    use HasFactory;
    protected $appends = ['image_url'];

    protected $fillable = [
        'name',
        'description',
        'base_price',
        'max_occupancy',
        'amenities',
        'image_path',
        'is_active',
    ];

    protected $casts = [
        'amenities' => 'array',
        'is_active' => 'boolean',
        'base_price' => 'decimal:2',
    ];

    /**
     * Get the room type's tier rank for service access.
     */
    protected function tierRank(): Attribute
    {
        return Attribute::get(function () {
            return match(true) {
                str_contains($this->name, 'Platinum') => 3,
                str_contains($this->name, 'Diamond') => 2,
                default => 1,
            };
        });
    }

    /**
     * Get the room type's primary image URL.
     */
    protected function imageUrl(): Attribute
    {
        return Attribute::get(function () {
            if ($this->image_path) {
                // Return URL if it's already an absolute URL (like from seeder), 
                // otherwise return the storage URL.
                return str_starts_with($this->image_path, 'http') 
                    ? $this->image_path 
                    : asset('storage/' . $this->image_path);
            }

            // High-quality architectural default based on name if possible
            return match(true) {
                str_contains($this->name, 'Gold') => 'https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&q=80&w=800',
                str_contains($this->name, 'Diamond') => 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?auto=format&fit=crop&q=80&w=800',
                str_contains($this->name, 'Platinum') => 'https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&q=80&w=800',
                default => 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?auto=format&fit=crop&q=80&w=800'
            };
        });
    }

    /**
     * Get the rooms for this room type.
     */
    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class);
    }
}
