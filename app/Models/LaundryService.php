<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LaundryService extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'description',
        'price_per_item',
        'tier_rank',
        'estimated_duration',
        'is_active',
    ];

    protected $casts = [
        'price_per_item' => 'decimal:2',
        'tier_rank' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Scope for active laundry services.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
