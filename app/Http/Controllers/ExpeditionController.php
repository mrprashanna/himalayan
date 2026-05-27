<?php

namespace App\Http\Controllers;

use App\Models\Expedition;
use Illuminate\Support\Str;

class ExpeditionController extends Controller
{
    public function index()
    {
        $expeditions = Expedition::active()->ordered()->get()
            ->map(fn($e) => $this->toArray($e))
            ->toArray();
        $categories = array_merge(['All'], \App\Models\ExpeditionCategory::active()->ordered()->pluck('name')->toArray());
        return view('expeditions.index', compact('expeditions', 'categories'));
    }

    public function show($slug)
    {
        $expedition = Expedition::where('slug', $slug)->active()->firstOrFail();
        $expeditionArr = $this->toArray($expedition);

        $itinerary = $expedition->itineraries->map(fn($i) => [
            'day' => $i->day_range,
            'title' => $i->title,
            'description' => $i->description,
        ])->toArray();

        $relatedExpeditions = Expedition::active()
            ->where('slug', '!=', $slug)
            ->take(3)->get()
            ->map(fn($e) => $this->toArray($e))
            ->toArray();

        $expedition = $expeditionArr;
        return view('expeditions.show', compact('expedition', 'itinerary', 'relatedExpeditions'));
    }

    public function everest()
    {
        return $this->show('everest');
    }

    public function k2()
    {
        return $this->show('k2');
    }

    public function eightThousanders()
    {
        $expeditions = Expedition::active()->byCategory('8000m Peak')->ordered()->get()
            ->map(fn($e) => $this->toArray($e))
            ->toArray();
        $categories = ['8000m Peak'];
        return view('expeditions.index', compact('expeditions', 'categories'))->with('pageTitle', '8000m Peaks');
    }

    public function sevenSummits()
    {
        $expeditions = Expedition::active()->byCategory('Seven Summits')->ordered()->get()
            ->map(fn($e) => $this->toArray($e))
            ->toArray();
        $categories = ['Seven Summits'];
        return view('expeditions.index', compact('expeditions', 'categories'))->with('pageTitle', 'Seven Summits');
    }

    public function fastTrack()
    {
        $expeditions = Expedition::active()->ordered()->take(4)->get()
            ->map(fn($e) => $this->toArray($e))
            ->toArray();
        $categories = ['All'];
        return view('expeditions.index', compact('expeditions', 'categories'))->with('pageTitle', 'Fast-Track Expeditions');
    }

    public function comboPackages()
    {
        $expeditions = Expedition::active()->ordered()->take(4)->get()
            ->map(fn($e) => $this->toArray($e))
            ->toArray();
        $categories = ['All'];
        return view('expeditions.index', compact('expeditions', 'categories'))->with('pageTitle', 'Combo Packages');
    }

    /**
     * Convert an Expedition model to the array format views expect.
     */
    private function toArray(Expedition $e): array
    {
        return [
            'title' => $e->title,
            'slug' => $e->slug,
            'category' => $e->category,
            'duration' => $e->duration,
            'altitude' => $e->altitude,
            'difficulty' => $e->difficulty,
            'price' => $e->price_display ?: ('$' . number_format($e->price)),
            'season' => $e->season,
            'group_size' => $e->group_size,
            'tagline' => $e->tagline,
            'overview' => $e->overview,
            'gradient' => $e->gradient,
            'image' => $e->featured_image ? asset('storage/' . $e->featured_image) : null,
            'meta_title' => $e->meta_title ?: $e->title . ' — Himalayan Explore Line',
            'meta_description' => $e->meta_description ?: strip_tags(Str::limit($e->overview, 160)),
            'meta_keywords' => $e->meta_keywords,
            'included' => $e->included ?: [],
            'not_included' => $e->not_included ?: [],
            'requirements' => $e->requirements ?: ['fitness' => '', 'experience' => '', 'gear' => ''],
            'gallery' => $e->gallery ?: [],
        ];
    }
}
