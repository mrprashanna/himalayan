<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrekCategory extends Model
{
    protected $fillable = [
        'name', 'slug', 'description', 'is_active', 'sort_order'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }

    public function treks()
    {
        return $this->hasMany(Trek::class, 'trek_category_id');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
