<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use Illuminate\Database\Seeder;

class HeroSlideSeeder extends Seeder
{
    public function run(): void
    {
        $slides = [
            [
                'title' => 'Conquer Everest',
                'subtitle' => 'Stand on top of the world at 8,849m with expert Sherpa guides',
                'eyebrow' => '8000m Expedition',
                'badge' => '2026 Bookings Now Open',
                'gradient' => 'from-blue-950 via-indigo-900 to-slate-900',
                'cta_primary_text' => 'Explore Expedition', 'cta_primary_url' => '/expeditions/everest',
                'cta_secondary_text' => 'Book a Free Call', 'cta_secondary_url' => '/enquiry',
                'sort_order' => 1,
            ],
            [
                'title' => 'Summit K2',
                'subtitle' => 'The Savage Mountain — Only for the most determined climbers',
                'eyebrow' => '8000m Expedition',
                'badge' => 'Limited Spots Available',
                'gradient' => 'from-slate-900 via-gray-800 to-zinc-900',
                'cta_primary_text' => 'Explore Expedition', 'cta_primary_url' => '/expeditions/k2',
                'cta_secondary_text' => 'Book a Free Call', 'cta_secondary_url' => '/enquiry',
                'sort_order' => 2,
            ],
            [
                'title' => 'Kilimanjaro Adventure',
                'subtitle' => 'Africa\'s highest peak — the perfect introduction to high-altitude mountaineering',
                'eyebrow' => 'Seven Summits',
                'badge' => 'Year-Round Departures',
                'gradient' => 'from-amber-950 via-orange-900 to-red-950',
                'cta_primary_text' => 'Explore Expedition', 'cta_primary_url' => '/expeditions/kilimanjaro',
                'cta_secondary_text' => 'Book a Free Call', 'cta_secondary_url' => '/enquiry',
                'sort_order' => 3,
            ],
            [
                'title' => 'Ama Dablam Expedition',
                'subtitle' => 'The Matterhorn of the Himalayas — Technical climbing at its finest',
                'eyebrow' => '6000m+ Peak',
                'badge' => 'Autumn 2026 Season',
                'gradient' => 'from-cyan-950 via-teal-900 to-emerald-950',
                'cta_primary_text' => 'Explore Expedition', 'cta_primary_url' => '/expeditions/ama-dablam',
                'cta_secondary_text' => 'Book a Free Call', 'cta_secondary_url' => '/enquiry',
                'sort_order' => 4,
            ],
            [
                'title' => 'Annapurna Base Camp',
                'subtitle' => 'Trek through rhododendron forests to one of the most stunning amphitheatres on Earth',
                'eyebrow' => 'Trekking',
                'badge' => 'Beginner Friendly',
                'gradient' => 'from-emerald-950 via-green-900 to-teal-950',
                'cta_primary_text' => 'Explore Trek', 'cta_primary_url' => '/trekking/annapurna-base-camp',
                'cta_secondary_text' => 'Book a Free Call', 'cta_secondary_url' => '/enquiry',
                'sort_order' => 5,
            ],
        ];

        foreach ($slides as $data) {
            HeroSlide::create($data);
        }
    }
}
