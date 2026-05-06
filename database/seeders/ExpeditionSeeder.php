<?php

namespace Database\Seeders;

use App\Models\Expedition;
use App\Models\ExpeditionItinerary;
use Illuminate\Database\Seeder;

class ExpeditionSeeder extends Seeder
{
    public function run(): void
    {
        $expeditions = [
            [
                'title' => 'Mt. Everest Expedition', 'slug' => 'everest', 'category' => '8000m Peak',
                'duration' => '60 Days', 'altitude' => '8,849m', 'difficulty' => 'Extreme',
                'price' => 45000, 'price_display' => '$45,000', 'season' => 'Spring (Apr-May)', 'group_size' => '8-12',
                'tagline' => 'The ultimate mountaineering achievement',
                'overview' => 'Stand on the highest point on Earth at 8,849m. Our Everest expedition is the gold standard in Himalayan mountaineering, offering unparalleled Sherpa support, meticulous safety protocols, and a proven route strategy that has delivered a 94% success rate over the past decade.',
                'gradient' => 'from-blue-900 to-indigo-950',
                'featured' => true, 'sort_order' => 1,
            ],
            [
                'title' => 'K2 Expedition', 'slug' => 'k2', 'category' => '8000m Peak',
                'duration' => '65 Days', 'altitude' => '8,611m', 'difficulty' => 'Extreme',
                'price' => 50000, 'price_display' => '$50,000', 'season' => 'Summer (Jun-Aug)', 'group_size' => '6-8',
                'tagline' => 'The Savage Mountain awaits the brave',
                'overview' => 'K2 is not just a mountain — it is the ultimate test of human endurance. At 8,611m, the world\'s second highest peak demands technical excellence, mental fortitude, and an unwavering team. Our K2 expedition offers the most comprehensive support system available.',
                'gradient' => 'from-slate-800 to-gray-950',
                'featured' => true, 'sort_order' => 2,
            ],
            [
                'title' => 'Manaslu Expedition', 'slug' => 'manaslu', 'category' => '8000m Peak',
                'duration' => '45 Days', 'altitude' => '8,163m', 'difficulty' => 'Very Hard',
                'price' => 28000, 'price_display' => '$28,000', 'season' => 'Autumn (Sep-Oct)', 'group_size' => '10-14',
                'tagline' => 'The Spirit Mountain of Nepal',
                'overview' => 'Manaslu, the eighth highest peak in the world, offers one of the most rewarding 8000m experiences. Often considered the best preparation for Everest, this expedition combines technical challenge with stunning beauty through remote Nepal.',
                'gradient' => 'from-teal-900 to-cyan-950',
                'featured' => true, 'sort_order' => 3,
            ],
            [
                'title' => 'Annapurna I Expedition', 'slug' => 'annapurna', 'category' => '8000m Peak',
                'duration' => '50 Days', 'altitude' => '8,091m', 'difficulty' => 'Extreme',
                'price' => 35000, 'price_display' => '$35,000', 'season' => 'Spring (Apr-May)', 'group_size' => '6-8',
                'tagline' => 'The Goddess of the Harvests',
                'overview' => 'Annapurna I was the first 8000m peak ever climbed, and it remains one of the most challenging. With some of the most dramatic mountain scenery on Earth, this expedition is for experienced climbers seeking the ultimate Himalayan challenge.',
                'gradient' => 'from-emerald-900 to-green-950',
                'featured' => true, 'sort_order' => 4,
            ],
            [
                'title' => 'Kilimanjaro', 'slug' => 'kilimanjaro', 'category' => 'Seven Summits',
                'duration' => '8 Days', 'altitude' => '5,895m', 'difficulty' => 'Moderate',
                'price' => 3500, 'price_display' => '$3,500', 'season' => 'Year-Round', 'group_size' => '8-16',
                'tagline' => 'Africa\'s crown jewel',
                'overview' => 'Rising above the African savanna, Kilimanjaro is the world\'s highest free-standing mountain. Our Machame Route expedition takes you through five distinct climate zones, from tropical rainforest to arctic summit, in one of the most accessible high-altitude adventures.',
                'gradient' => 'from-amber-900 to-orange-950',
                'featured' => true, 'sort_order' => 5,
            ],
            [
                'title' => 'Aconcagua', 'slug' => 'aconcagua', 'category' => 'Seven Summits',
                'duration' => '18 Days', 'altitude' => '6,961m', 'difficulty' => 'Challenging',
                'price' => 6500, 'price_display' => '$6,500', 'season' => 'Dec-Feb', 'group_size' => '8-12',
                'tagline' => 'South America\'s crown',
                'overview' => 'Aconcagua is the highest peak outside Asia and the perfect stepping stone to 8000m mountaineering. Our expedition via the Normal Route provides a comprehensive high-altitude experience with world-class support.',
                'gradient' => 'from-rose-900 to-pink-950',
                'featured' => false, 'sort_order' => 6,
            ],
            [
                'title' => 'Elbrus', 'slug' => 'elbrus', 'category' => 'Seven Summits',
                'duration' => '10 Days', 'altitude' => '5,642m', 'difficulty' => 'Moderate',
                'price' => 3200, 'price_display' => '$3,200', 'season' => 'Jun-Sep', 'group_size' => '8-14',
                'tagline' => 'Europe\'s highest summit',
                'overview' => 'Mount Elbrus, a dormant volcano in the Caucasus Mountains, is the highest peak in Europe. This is an excellent introductory mountaineering expedition, combining glacier travel with breathtaking Caucasus scenery.',
                'gradient' => 'from-sky-900 to-blue-950',
                'featured' => false, 'sort_order' => 7,
            ],
            [
                'title' => 'Ama Dablam', 'slug' => 'ama-dablam', 'category' => '6000m+ Peak',
                'duration' => '28 Days', 'altitude' => '6,812m', 'difficulty' => 'Hard',
                'price' => 8500, 'price_display' => '$8,500', 'season' => 'Autumn (Oct-Nov)', 'group_size' => '6-10',
                'tagline' => 'The Matterhorn of the Himalayas',
                'overview' => 'Often called the most beautiful mountain in the world, Ama Dablam is a technical mountaineering showcase. Its dramatic ridgeline and exposed climbing make it one of the most sought-after expeditions in the Himalayas.',
                'gradient' => 'from-violet-900 to-purple-950',
                'featured' => true, 'sort_order' => 8,
            ],
        ];

        foreach ($expeditions as $data) {
            Expedition::create($data);
        }

        // Seed itineraries for all expeditions
        $itinerary = [
            ['day_range' => 'Day 1-2', 'title' => 'Arrival & Preparation', 'description' => 'Arrive in Kathmandu. Team briefing, gear check, and cultural orientation. Visit the mountaineering museum and enjoy a welcome dinner.', 'sort_order' => 1],
            ['day_range' => 'Day 3-5', 'title' => 'Approach Trek', 'description' => 'Begin the approach trek through stunning mountain valleys. Gradual acclimatization with carefully planned altitude gains.', 'sort_order' => 2],
            ['day_range' => 'Day 6-10', 'title' => 'Base Camp Establishment', 'description' => 'Arrive at base camp. Set up camp, begin acclimatization rotations, and prepare for the climb ahead.', 'sort_order' => 3],
            ['day_range' => 'Day 11-20', 'title' => 'Acclimatization Rotations', 'description' => 'Multiple rotation climbs to higher camps. Build strength and adapt to altitude with expert guidance.', 'sort_order' => 4],
            ['day_range' => 'Day 21-30', 'title' => 'High Camp & Summit Push', 'description' => 'Establish high camps. Wait for optimal weather window. Execute summit push with full Sherpa support.', 'sort_order' => 5],
            ['day_range' => 'Day 31-35', 'title' => 'Descent & Celebration', 'description' => 'Safe descent to base camp. Trek out to civilization. Celebration dinner in Kathmandu with certificates.', 'sort_order' => 6],
        ];

        foreach (Expedition::all() as $expedition) {
            foreach ($itinerary as $item) {
                $expedition->itineraries()->create($item);
            }
        }
    }
}
