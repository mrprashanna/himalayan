<?php

namespace App\Http\Controllers;

use App\Models\TeamMember;

class TeamController extends Controller
{
    public function index()
    {
        $directors = TeamMember::active()->directors()->ordered()->get()
            ->map(function ($m) {
                return [
                    'name' => $m->name,
                    'title' => $m->title,
                    'slug' => $m->slug,
                    'bio' => $m->bio,
                    'achievements' => $m->achievements ?? [],
                    'gradient' => $m->gradient,
                    'image' => $m->featured_image ? asset('storage/' . $m->featured_image) : null,
                ];
            })->toArray();

        $guides = TeamMember::active()->guides()->ordered()->get()
            ->map(function ($m) {
                return [
                    'name' => $m->name,
                    'title' => $m->title,
                    'specialty' => $m->achievements[1] ?? '',
                    'summits' => $m->achievements[0] ?? '',
                    'image' => $m->featured_image ? asset('storage/' . $m->featured_image) : null,
                ];
            })->toArray();

        return view('pages.team', compact('directors', 'guides'));
    }
}
