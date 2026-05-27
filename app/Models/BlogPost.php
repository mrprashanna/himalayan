<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogPost extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'category',
        'blog_category_id',
        'author',
        'read_time',
        'gradient',
        'featured_image',
        'is_published',
        'published_at',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function blogCategory()
    {
        return $this->belongsTo(BlogCategory::class, 'blog_category_id');
    }

    public function getCategoryAttribute()
    {
        return $this->blogCategory ? $this->blogCategory->name : ($this->attributes['category'] ?? '');
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function scopeByCategory($query, string $category)
    {
        return $query->whereHas('blogCategory', function ($q) use ($category) {
            $q->where('name', $category);
        })->orWhere('category', $category);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
