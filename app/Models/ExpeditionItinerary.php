<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExpeditionItinerary extends Model
{
    protected $fillable = [
        'expedition_id', 'day_range', 'title', 'description', 'sort_order',
    ];

    /**
     * Get the expedition that owns this itinerary item.
     */
    public function expedition(): BelongsTo
    {
        return $this->belongsTo(Expedition::class);
    }
}
