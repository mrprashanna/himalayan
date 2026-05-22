<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use Illuminate\Database\Seeder;

class BlogPostSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            [
                'title' => 'Spring 2026 Everest Season: What to Expect',
                'slug' => 'spring-2026-everest-season',
                'excerpt' => 'Our comprehensive preview of the upcoming Everest spring season, including route conditions, weather forecasts, and team preparations.',
                'content' => '<p>The spring 2026 Everest season is shaping up to be one of the most exciting in recent memory. With improved weather prediction technology and route conditions looking favorable, expectations are high for strong summit success rates.</p><h2>Route Conditions</h2><p>Early reconnaissance reports indicate that the Khumbu Icefall is in relatively stable condition this season, with fewer seracs positioned above the standard route than in previous years. The icefall doctors have already begun the painstaking work of fixing ladders and ropes through this treacherous section.</p><h2>Weather Outlook</h2><p>Long-range forecasts suggest a later-than-average monsoon arrival, potentially extending the summit window into the first week of June. This could provide additional opportunities for teams to wait for optimal conditions.</p><h2>Our Team Preparations</h2><p>Our 2026 Everest team has been in training since January, with mandatory fitness assessments and gear checks completed. All team members have completed rigorous physical preparation and are in peak condition for the challenge ahead.</p>',
                'category' => 'Everest',
                'author' => 'Rajesh Himalaya',
                'read_time' => '6 min read',
                'gradient' => 'from-blue-800 to-indigo-900',
                'is_published' => true,
                'published_at' => '2026-03-15 10:00:00',
            ],
            [
                'title' => 'Essential Gear Guide for 8000m Expeditions',
                'slug' => 'essential-gear-guide-8000m',
                'excerpt' => 'A definitive checklist for your high-altitude expedition gear, from base camp to summit.',
                'content' => '<p>Proper equipment can mean the difference between summit success and a difficult retreat. This comprehensive gear guide covers everything you need for an 8000m expedition.</p><h2>Layering System</h2><p>The key to staying warm and dry at extreme altitude is an effective layering system. We recommend a base layer of merino wool, an insulating mid-layer of high-loft down, and a waterproof outer shell rated for extreme conditions.</p>',
                'category' => 'Gear',
                'author' => 'Sophie Ashford',
                'read_time' => '8 min read',
                'gradient' => 'from-gray-800 to-slate-900',
                'is_published' => true,
                'published_at' => '2025-12-10 10:00:00',
            ],
            [
                'title' => 'K2: Lessons from the 2025 Summer Season',
                'slug' => 'k2-lessons-2025',
                'excerpt' => 'Key takeaways from a challenging but successful K2 season, including weather patterns and route strategies.',
                'content' => '<p>The 2025 K2 summer season brought both triumph and challenge. Our team successfully guided all members to the summit, but not without valuable lessons learned.</p>',
                'category' => 'K2',
                'author' => 'Rajesh Himalaya',
                'read_time' => '7 min read',
                'gradient' => 'from-slate-800 to-zinc-900',
                'is_published' => true,
                'published_at' => '2025-11-05 10:00:00',
            ],
        ];

        foreach ($posts as $data) {
            BlogPost::create($data);
        }
    }
}
