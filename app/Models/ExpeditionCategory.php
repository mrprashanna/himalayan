<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExpeditionCategory extends Model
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

    public function expeditions(): HasMany
    {
        return $this->hasMany(Expedition::class, 'expedition_category_id');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
