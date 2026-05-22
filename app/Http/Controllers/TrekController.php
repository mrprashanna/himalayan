<?php

namespace App\Http\Controllers;

use App\Models\Trek;
use Illuminate\Support\Str;

class TrekController extends Controller
{
    public function index()
    {
        $treks = Trek::active()->ordered()->get()
            ->map(fn($t) => $this->toArray($t))
            ->toArray();
        
        $categories = array_merge(['All'], \App\Models\TrekCategory::active()->ordered()->pluck('name')->toArray());
        return view('trekking.index', compact('treks', 'categories'));
    }

    public function show($slug)
    {
        $trek = Trek::where('slug', $slug)->active()->firstOrFail();
        $trekArr = $this->toArray($trek);

        $relatedTreks = Trek::active()
            ->where('slug', '!=', $slug)
            ->take(3)->get()
            ->map(fn($t) => $this->toArray($t))
            ->toArray();

        $trek = $trekArr;
        return view('trekking.show', compact('trek', 'relatedTreks'));
    }

    private function toArray(Trek $t): array
    {
        return [
            'title' => $t->title,
            'slug' => $t->slug,
            'category' => $t->category,
            'duration' => $t->duration,
            'distance' => $t->altitude, // maps to altitude field which stores max_elevation/distance
            'max_elevation' => $t->altitude,
            'altitude' => $t->altitude,
            'difficulty' => $t->difficulty,
            'price' => $t->price_display ?: ('$' . number_format($t->price)),
            'season' => $t->season,
            'tagline' => $t->tagline,
            'overview' => $t->overview,
            'gradient' => $t->gradient,
            'image' => $t->featured_image ? asset('storage/' . $t->featured_image) : null,
            'start_point' => '', // Will be added when views need it
            'meta_title' => $t->meta_title ?: $t->title . ' — Himalayan Explore Line',
            'meta_description' => $t->meta_description ?: strip_tags(Str::limit($t->overview, 160)),
            'meta_keywords' => $t->meta_keywords,
            'itinerary' => $t->itinerary ?: [],
            'included' => $t->included ?: [],
            'not_included' => $t->not_included ?: [],
            'requirements' => $t->requirements ?: ['fitness' => '', 'experience' => '', 'gear' => ''],
            'gallery' => $t->gallery ?: [],
        ];
    }
}
