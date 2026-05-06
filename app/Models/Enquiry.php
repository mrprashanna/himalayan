<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    protected $fillable = [
        'type', 'name', 'email', 'phone', 'message',
        'expedition_slug', 'experience_level', 'preferred_date',
        'group_size', 'status', 'read_at',
    ];

    protected $casts = [
        'read_at' => 'datetime',
    ];

    public function scopeUnread($query)
    {
        return $query->whereNull('read_at');
    }

    public function scopeGeneral($query)
    {
        return $query->where('type', 'general');
    }

    public function scopeExpedition($query)
    {
        return $query->where('type', 'expedition');
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Mark the enquiry as read.
     */
    public function markAsRead(): void
    {
        $this->update(['read_at' => now()]);
    }
}
