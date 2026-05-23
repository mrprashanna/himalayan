<?php

namespace App\Http\Controllers;

use App\Models\GalleryItem;
use App\Models\TrekCategory;
use App\Models\ActivityCategory;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    /**
     * Display the public gallery page.
     */
    public function index()
    {
        // Get active gallery images and videos ordered by sort_order
        $images = GalleryItem::active()
            ->where('type', 'image')
            ->ordered()
            ->get();

        $videos = GalleryItem::active()
            ->where('type', 'video')
            ->ordered()
            ->get();

        // Share navbar variables just in case navbar needs them
        $trekCategories = TrekCategory::with(['treks' => function ($q) {
            $q->active()->ordered();
        }])->active()->ordered()->get();

        $activityCategories = ActivityCategory::with(['activities' => function ($q) {
            $q->active()->ordered();
        }])->active()->ordered()->get();

        return view('pages.gallery', compact('images', 'videos', 'trekCategories', 'activityCategories'));
    }
}
