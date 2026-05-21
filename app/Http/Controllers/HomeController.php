<?php

namespace App\Http\Controllers;


use App\Models\Expedition;
use App\Models\Testimonial;
use App\Models\TeamMember;
use App\Models\BlogPost;
use App\Models\Setting;

class HomeController extends Controller
{
    public function index()
    {


        $stats = [
            ['value' => (int) Setting::getValue('stat_years_experience', 30), 'suffix' => Setting::getValue('stat_years_suffix', '+'), 'label' => Setting::getValue('stat_years_label', 'Years of Combined Experience')],
            ['value' => (int) Setting::getValue('stat_clients', 500), 'suffix' => Setting::getValue('stat_clients_suffix', '+'), 'label' => Setting::getValue('stat_clients_label', 'Clients Successfully Guided')],
            ['value' => (int) Setting::getValue('stat_success_rate', 94), 'suffix' => Setting::getValue('stat_success_rate_suffix', '%'), 'label' => Setting::getValue('stat_success_rate_label', 'Overall Summit Success Rate')],
            ['value' => (int) Setting::getValue('stat_summits', 1200), 'suffix' => Setting::getValue('stat_summits_suffix', '+'), 'label' => Setting::getValue('stat_summits_label', 'Successful Summits')],
        ];

        $expeditions = Expedition::active()->ordered()->take(3)->get()
            ->map(function ($exp) {
                return [
                    'title' => $exp->title,
                    'slug' => $exp->slug,
                    'category' => $exp->category,
                    'duration' => $exp->duration,
                    'altitude' => $exp->altitude,
                    'difficulty' => $exp->difficulty,
                    'price' => $exp->price_display ?: ('$' . number_format($exp->price)),
                    'tagline' => $exp->tagline,
                    'gradient' => $exp->gradient,
                    'image' => $exp->featured_image ? asset('storage/' . $exp->featured_image) : null,
                ];
            })->toArray();

        $testimonials = Testimonial::active()->ordered()->get()
            ->map(function ($t) {
                return [
                    'quote' => $t->quote,
                    'name' => $t->name,
                    'expedition' => $t->expedition,
                    'year' => $t->year,
                    'rating' => $t->rating,
                ];
            })->toArray();

        $news = BlogPost::published()->latest('published_at')->take(3)->get()
            ->map(function ($post) {
                return [
                    'title' => $post->title,
                    'slug' => $post->slug,
                    'excerpt' => $post->excerpt,
                    'category' => $post->category,
                    'date' => $post->published_at->format('F j, Y'),
                    'read_time' => $post->read_time,
                    'gradient' => $post->gradient,
                    'image' => $post->featured_image ? asset('storage/' . $post->featured_image) : null,
                ];
            })->toArray();

        $team = TeamMember::active()->directors()->ordered()->get()
            ->map(function ($member) {
                return [
                    'name' => $member->name,
                    'title' => $member->title,
                    'slug' => $member->slug,
                    'achievements' => $member->achievements ?? [],
                    'gradient' => $member->gradient,
                    'image' => $member->featured_image ? asset('storage/' . $member->featured_image) : null,
                ];
            })->toArray();

        // Load all settings at once for the view
        $allSettings = Setting::all()->pluck('value', 'key')->toArray();

        return view('pages.home', compact('stats', 'expeditions', 'testimonials', 'news', 'team', 'allSettings'));
    }
}
