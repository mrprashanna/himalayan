<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ActivityCategory;
use Illuminate\Support\Str;

class ActivityController extends Controller
{
    public function index()
    {
        $activities = Activity::active()->ordered()->get()
            ->map(fn($a) => $this->toArray($a))
            ->toArray();
        
        $categories = array_merge(['All'], ActivityCategory::active()->ordered()->pluck('name')->toArray());
        return view('activities.index', compact('activities', 'categories'));
    }

    public function show($slug)
    {
        $activity = Activity::where('slug', $slug)->active()->firstOrFail();
        $activityArr = $this->toArray($activity);

        // Fetch related activities from the same category first, or general active activities
        $relatedActivities = Activity::active()
            ->where('slug', '!=', $slug)
            ->where(function($q) use ($activity) {
                if ($activity->activity_category_id) {
                    $q->where('activity_category_id', $activity->activity_category_id);
                }
            })
            ->take(3)->get();

        if ($relatedActivities->count() < 3) {
            $excludeIds = array_merge([$activity->id], $relatedActivities->pluck('id')->toArray());
            $extra = Activity::active()
                ->whereNotIn('id', $excludeIds)
                ->take(3 - $relatedActivities->count())
                ->get();
            $relatedActivities = $relatedActivities->concat($extra);
        }

        $relatedActivitiesArr = $relatedActivities->map(fn($a) => $this->toArray($a))->toArray();

        $activity = $activityArr;
        $relatedActivities = $relatedActivitiesArr;

        return view('activities.show', compact('activity', 'relatedActivities'));
    }

    private function toArray(Activity $a): array
    {
        return [
            'id' => $a->id,
            'title' => $a->title,
            'slug' => $a->slug,
            'category' => $a->activityCategory ? $a->activityCategory->name : '',
            'duration' => $a->duration,
            'difficulty' => $a->difficulty,
            'price' => $a->price_display ?: ('$' . number_format($a->price)),
            'season' => $a->season,
            'group_size' => $a->group_size,
            'tagline' => $a->tagline,
            'overview' => $a->overview,
            'gradient' => $a->gradient,
            'image' => $a->featured_image ? asset('storage/' . $a->featured_image) : null,
            'meta_title' => $a->meta_title ?: $a->title . ' — Himalayan Explore Line',
            'meta_description' => $a->meta_description ?: strip_tags(Str::limit($a->overview, 160)),
            'meta_keywords' => $a->meta_keywords,
            'requirements' => $a->requirements ?: ['fitness' => '', 'experience' => '', 'gear' => ''],
            'gallery' => $a->gallery ?: [],
        ];
    }
}
