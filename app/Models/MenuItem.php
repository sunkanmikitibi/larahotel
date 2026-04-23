<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MenuItem extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'description',
        'category',
        'price',
        'tier_rank',
        'image',
        'is_available',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'tier_rank' => 'integer',
        'is_available' => 'boolean',
    ];

    /**
     * Scope for available menu items.
     */
    public function scopeAvailable($query)
    {
        return $query->where('is_available', true);
    }

    /**
     * Scope for menu items by category.
     */
    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }
}
