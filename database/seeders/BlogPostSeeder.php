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
                'content' => '<p>The spring 2026 Everest season is shaping up to be one of the most exciting in recent memory. With improved weather prediction technology and route conditions looking favorable, expectations are high for strong summit success rates.</p><h2>Route Conditions</h2><p>Early reconnaissance reports indicate that the Khumbu Icefall is in relatively stable condition this season, with fewer seracs positioned above the standard route than in previous years. The icefall doctors have already begun the painstaking work of fixing ladders and ropes through this treacherous section.</p><h2>Weather Outlook</h2><p>Long-range forecasts suggest a later-than-average monsoon arrival, potentially extending the summit window into the first week of June. This could provide additional opportunities for teams to wait for optimal conditions.</p><h2>Our Team Preparations</h2><p>Our 2026 Everest team has been in training since January, with mandatory fitness assessments and gear checks completed. All team members have undergone our hypoxic training programme and are in peak physical condition for the challenge ahead.</p>',
                'category' => 'Everest',
                'author' => 'Rajesh Himalaya',
                'read_time' => '6 min read',
                'gradient' => 'from-blue-800 to-indigo-900',
                'is_published' => true,
                'published_at' => '2026-03-15 10:00:00',
            ],
            [
                'title' => 'New Hypoxic Training Centre Opens in Kathmandu',
                'slug' => 'hypoxic-training-centre-kathmandu',
                'excerpt' => 'State-of-the-art altitude simulation facility now available for pre-expedition training.',
                'content' => '<p>We are thrilled to announce the opening of our new Hypoxic Training Centre in Kathmandu. This state-of-the-art facility features the latest altitude simulation technology, allowing climbers to prepare for high-altitude environments in a controlled setting.</p><h2>Facility Features</h2><p>The centre includes four individual hypoxic chambers, each capable of simulating altitudes up to 8,000m. With real-time blood oxygen monitoring, heart rate tracking, and guided training sessions, climbers can safely push their physiological limits before ever setting foot on the mountain.</p><h2>Training Programmes</h2><p>We offer three levels of hypoxic training programmes: Foundation (for first-time high-altitude trekkers), Advanced (for 6000m+ peak aspirants), and Elite (for 8000m expedition preparation). Each programme is tailored to individual fitness levels and expedition goals.</p>',
                'category' => 'Training',
                'author' => 'Sophie Ashford',
                'read_time' => '4 min read',
                'gradient' => 'from-teal-800 to-cyan-900',
                'is_published' => true,
                'published_at' => '2026-02-28 10:00:00',
            ],
            [
                'title' => 'HEL Foundation Builds 5th School in Solukhumbu',
                'slug' => 'hel-foundation-fifth-school',
                'excerpt' => 'Our foundation\'s latest project brings education to remote mountain communities.',
                'content' => '<p>The Himalayan Explore Line Foundation has completed construction of its fifth school in the Solukhumbu district of Nepal. The new primary school will serve approximately 120 children from surrounding mountain communities.</p><h2>Community Impact</h2><p>Education access in remote Himalayan regions remains a significant challenge. Many children in these areas must walk several hours each day to reach the nearest school. Our new facility brings education directly to the community, eliminating this barrier.</p><h2>Sustainable Design</h2><p>The school was built using earthquake-resistant construction techniques and incorporates solar power for electricity. Local materials and labour were used wherever possible, supporting the local economy and ensuring the community has the knowledge to maintain the building.</p>',
                'category' => 'Foundation',
                'author' => 'Pemba Dorje Sherpa',
                'read_time' => '5 min read',
                'gradient' => 'from-emerald-800 to-green-900',
                'is_published' => true,
                'published_at' => '2026-01-20 10:00:00',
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
            [
                'title' => 'Nutrition at Altitude: Fuelling Your Summit Bid',
                'slug' => 'nutrition-at-altitude',
                'excerpt' => 'How to maintain energy and performance when your body is working hardest.',
                'content' => '<p>Proper nutrition is often overlooked in expedition preparation, but it can make or break your summit attempt. At altitude, your body requires significantly more calories while simultaneously losing appetite.</p>',
                'category' => 'Training',
                'author' => 'Dr. James Whitmore',
                'read_time' => '5 min read',
                'gradient' => 'from-orange-800 to-amber-900',
                'is_published' => true,
                'published_at' => '2025-10-18 10:00:00',
            ],
        ];

        foreach ($posts as $data) {
            BlogPost::create($data);
        }
    }
}
