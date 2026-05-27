<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Expedition extends Model
{
    protected $fillable = [
        'title', 'slug', 'category', 'expedition_category_id', 'duration', 'altitude', 'difficulty',
        'price', 'currency', 'price_display', 'season', 'group_size', 'tagline',
        'overview', 'gradient', 'featured_image', 'featured', 'is_active', 'sort_order',
        'meta_title', 'meta_description', 'meta_keywords',
        'included', 'not_included', 'requirements', 'gallery',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'featured' => 'boolean',
        'is_active' => 'boolean',
        'included' => 'array',
        'not_included' => 'array',
        'requirements' => 'array',
        'gallery' => 'array',
    ];

    /**
     * Get the itinerary items for this expedition.
     */
    public function itineraries(): HasMany
    {
        return $this->hasMany(ExpeditionItinerary::class)->orderBy('sort_order');
    }

    public function expeditionCategory()
    {
        return $this->belongsTo(ExpeditionCategory::class, 'expedition_category_id');
    }

    public function getCategoryAttribute()
    {
        return $this->expeditionCategory ? $this->expeditionCategory->name : ($this->attributes['category'] ?? '');
    }

    /**
     * Scope to only active expeditions.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to only featured expeditions.
     */
    public function scopeFeatured($query)
    {
        return $query->where('featured', true);
    }

    /**
     * Scope to filter by category.
     */
    public function scopeByCategory($query, string $category)
    {
        return $query->whereHas('expeditionCategory', function ($q) use ($category) {
            $q->where('name', $category);
        })->orWhere('category', $category);
    }

    /**
     * Scope to order by sort_order.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }

    /**
     * Get the route key name for route model binding.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
