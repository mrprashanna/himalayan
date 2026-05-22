<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $fillable = [
        'activity_category_id', 'title', 'slug', 'duration', 'difficulty',
        'price', 'currency', 'price_display', 'season', 'group_size', 'tagline',
        'overview', 'gradient', 'featured_image', 'featured', 'is_active', 'sort_order',
        'requirements', 'gallery',
        'meta_title', 'meta_description', 'meta_keywords',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'featured' => 'boolean',
        'is_active' => 'boolean',
        'requirements' => 'array',
        'gallery' => 'array',
    ];

    public function activityCategory()
    {
        return $this->belongsTo(ActivityCategory::class, 'activity_category_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('featured', true);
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
