<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    protected $fillable = [
        'name', 'title', 'slug', 'bio', 'role', 'achievements',
        'gradient', 'featured_image', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'achievements' => 'array',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeDirectors($query)
    {
        return $query->whereRaw('LOWER(role) = ?', ['director']);
    }

    public function scopeGuides($query)
    {
        return $query->whereRaw('LOWER(role) = ?', ['guide']);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }
}
