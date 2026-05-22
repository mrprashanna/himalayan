<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trek extends Model
{
    protected $fillable = [
        'title', 'slug', 'category', 'trek_category_id', 'duration', 'altitude', 'difficulty',
        'price', 'currency', 'price_display', 'season', 'group_size', 'tagline',
        'overview', 'gradient', 'featured_image', 'featured', 'is_active', 'sort_order',
        'meta_title', 'meta_description', 'meta_keywords',
        'itinerary', 'included', 'not_included', 'requirements', 'gallery',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'featured' => 'boolean',
        'is_active' => 'boolean',
        'itinerary' => 'array',
        'included' => 'array',
        'not_included' => 'array',
        'requirements' => 'array',
        'gallery' => 'array',
    ];

    public function trekCategory()
    {
        return $this->belongsTo(TrekCategory::class, 'trek_category_id');
    }

    public function getCategoryAttribute()
    {
        return $this->trekCategory ? $this->trekCategory->name : ($this->attributes['category'] ?? '');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('featured', true);
    }

    public function scopeByCategory($query, string $category)
    {
        return $query->whereHas('trekCategory', function ($q) use ($category) {
            $q->where('name', $category);
        })->orWhere('category', $category);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
