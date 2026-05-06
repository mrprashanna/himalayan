<?php

namespace Database\Seeders;

use App\Models\Trek;
use Illuminate\Database\Seeder;

class TrekSeeder extends Seeder
{
    public function run(): void
    {
        $treks = [
            [
                'title' => 'Everest Base Camp Trek', 'slug' => 'everest-base-camp', 'category' => 'Classic',
                'duration' => '14 Days', 'altitude' => '5,364m', 'difficulty' => 'Moderate-Hard',
                'price' => 2200, 'price_display' => '$2,200', 'season' => 'Spring & Autumn', 'group_size' => '8-14',
                'tagline' => 'Walk in the footsteps of legends to the base of the world\'s highest peak',
                'overview' => 'The Everest Base Camp trek is the most iconic trek in the world. Journey through Sherpa villages, ancient monasteries, and breathtaking mountain scenery to reach the foot of Mt. Everest at 5,364m.',
                'gradient' => 'from-blue-900 to-indigo-950',
                'featured' => true, 'sort_order' => 1,
            ],
            [
                'title' => 'Annapurna Circuit', 'slug' => 'annapurna-circuit', 'category' => 'Classic',
                'duration' => '18 Days', 'altitude' => '5,416m', 'difficulty' => 'Moderate-Hard',
                'price' => 1800, 'price_display' => '$1,800', 'season' => 'Spring & Autumn', 'group_size' => '8-14',
                'tagline' => 'The classic Himalayan circuit through the world\'s deepest valley',
                'overview' => 'Circle the entire Annapurna massif, crossing the legendary Thorong La Pass at 5,416m. This trek traverses diverse landscapes from subtropical forests to arid high-altitude desert.',
                'gradient' => 'from-emerald-900 to-green-950',
                'featured' => true, 'sort_order' => 2,
            ],
            [
                'title' => 'Langtang Valley Trek', 'slug' => 'langtang-valley', 'category' => 'Off the Beaten Path',
                'duration' => '10 Days', 'altitude' => '4,984m', 'difficulty' => 'Moderate',
                'price' => 1400, 'price_display' => '$1,400', 'season' => 'Spring & Autumn', 'group_size' => '6-12',
                'tagline' => 'Nepal\'s most beautiful valley — close to Kathmandu, far from crowds',
                'overview' => 'The Langtang Valley trek takes you into one of Nepal\'s most beautiful and least-visited regions. Known as the Valley of Glaciers, this trek offers intimate mountain experiences with stunning views of Langtang Lirung.',
                'gradient' => 'from-cyan-900 to-teal-950',
                'featured' => false, 'sort_order' => 3,
            ],
            [
                'title' => 'Manaslu Circuit Trek', 'slug' => 'manaslu-circuit', 'category' => 'Remote',
                'duration' => '16 Days', 'altitude' => '5,106m', 'difficulty' => 'Hard',
                'price' => 2000, 'price_display' => '$2,000', 'season' => 'Spring & Autumn', 'group_size' => '6-10',
                'tagline' => 'Circle the spirit mountain through remote Himalayan villages',
                'overview' => 'The Manaslu Circuit is often called the best trek in Nepal by those who have done it. Circumnavigating the world\'s eighth highest peak, this remote adventure passes through restricted areas of extraordinary cultural heritage.',
                'gradient' => 'from-violet-900 to-purple-950',
                'featured' => true, 'sort_order' => 4,
            ],
            [
                'title' => 'Annapurna Base Camp Trek', 'slug' => 'annapurna-base-camp', 'category' => 'Classic',
                'duration' => '10 Days', 'altitude' => '4,130m', 'difficulty' => 'Moderate',
                'price' => 1500, 'price_display' => '$1,500', 'season' => 'Year-Round (except monsoon)', 'group_size' => '8-14',
                'tagline' => 'Journey to the heart of the Annapurna sanctuary',
                'overview' => 'Trek into the natural amphitheatre of the Annapurna Sanctuary, surrounded by towering peaks on all sides. This relatively short trek packs incredible scenery into every day, from rhododendron forests to pristine glacial basins.',
                'gradient' => 'from-amber-900 to-orange-950',
                'featured' => true, 'sort_order' => 5,
            ],
            [
                'title' => 'Upper Mustang Trek', 'slug' => 'upper-mustang', 'category' => 'Remote',
                'duration' => '14 Days', 'altitude' => '4,010m', 'difficulty' => 'Moderate',
                'price' => 2800, 'price_display' => '$2,800', 'season' => 'Mar-Nov', 'group_size' => '6-10',
                'tagline' => 'The last forbidden kingdom — a journey through time',
                'overview' => 'Upper Mustang was closed to foreigners until 1992 and remains one of the most culturally preserved regions in Nepal. This trek through the desert-like landscape offers cave monasteries, ancient walled cities, and a landscape reminiscent of Tibet.',
                'gradient' => 'from-red-900 to-rose-950',
                'featured' => false, 'sort_order' => 6,
            ],
        ];

        foreach ($treks as $data) {
            Trek::create($data);
        }
    }
}
