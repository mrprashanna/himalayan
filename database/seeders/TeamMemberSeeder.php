<?php

namespace Database\Seeders;

use App\Models\TeamMember;
use Illuminate\Database\Seeder;

class TeamMemberSeeder extends Seeder
{
    public function run(): void
    {
        // Directors
        $directors = [
            [
                'name' => 'Rajesh Himalaya', 'title' => 'Founder & Lead Expedition Director', 'slug' => 'rajesh-himalaya',
                'bio' => 'With over 25 years of Himalayan expedition experience and 52 successful 8000m summits, Rajesh founded Himalayan Explore Line with a vision to make world-class mountaineering accessible through safety-first leadership.',
                'role' => 'director',
                'achievements' => ['52 Successful 8000m Summits', 'Former Special Forces Officer', 'Guinness World Record Holder', 'IFMGA Certified Mountain Guide', 'National Geographic Featured Explorer'],
                'gradient' => 'from-hel-primary to-hel-dark',
                'sort_order' => 1,
            ],
            [
                'name' => 'Pemba Dorje Sherpa', 'title' => 'Head Sherpa & Senior Guide', 'slug' => 'pemba-dorje',
                'bio' => 'Born in Solukhumbu, Pemba Dorje is one of the most experienced Sherpa guides in the industry. His intimate knowledge of the Himalayas, combined with technical expertise and calm leadership, makes him an invaluable asset to every expedition.',
                'role' => 'director',
                'achievements' => ['30+ 8000m Ascents', 'IFMGA Certified', '12x Everest Summiteer', 'Rescue Specialist', 'Avalanche Safety Expert'],
                'gradient' => 'from-hel-primary to-blue-900',
                'sort_order' => 2,
            ],
            [
                'name' => 'Sophie Ashford', 'title' => 'Head of Operations & Logistics', 'slug' => 'sophie-ashford',
                'bio' => 'Sophie brings operational excellence to every expedition. As the youngest British woman to complete all 14 eight-thousanders, she combines firsthand expedition experience with world-class logistics management.',
                'role' => 'director',
                'achievements' => ['14 Peaks Completed', 'Youngest British Summiteer (All 8000ers)', 'MBA in Adventure Tourism', 'Wilderness First Responder', 'Former RAF Logistics Officer'],
                'gradient' => 'from-blue-800 to-hel-dark',
                'sort_order' => 3,
            ],
        ];

        // Guides
        $guides = [
            ['name' => 'Mingma Tenzing Sherpa', 'title' => 'Senior High-Altitude Guide', 'slug' => 'mingma-tenzing', 'role' => 'guide', 'bio' => 'Everest & K2 Specialist with 18 x 8000m summits.', 'achievements' => ['18 x 8000m Summits', 'Everest & K2 Specialist'], 'sort_order' => 4],
            ['name' => 'Dawa Yangzum Sherpa', 'title' => 'Lead Female Guide', 'slug' => 'dawa-yangzum', 'role' => 'guide', 'bio' => 'Technical Peak Specialist with 12 x 8000m summits.', 'achievements' => ['12 x 8000m Summits', 'Technical Peak Specialist'], 'sort_order' => 5],
            ['name' => 'Lakpa Nuru Sherpa', 'title' => 'Route-Setting Specialist', 'slug' => 'lakpa-nuru', 'role' => 'guide', 'bio' => 'Icefall & Fixed Rope Expert with 15 x 8000m summits.', 'achievements' => ['15 x 8000m Summits', 'Icefall & Fixed Rope Expert'], 'sort_order' => 6],
            ['name' => 'Dr. James Whitmore', 'title' => 'Expedition Physician', 'slug' => 'dr-james-whitmore', 'role' => 'guide', 'bio' => 'High-Altitude Medicine specialist with 6 x 8000m summits.', 'achievements' => ['6 x 8000m Summits', 'High-Altitude Medicine Specialist'], 'sort_order' => 7],
            ['name' => 'Pasang Rita Sherpa', 'title' => 'Camp Manager', 'slug' => 'pasang-rita', 'role' => 'guide', 'bio' => 'Base Camp Operations specialist with 22 x 8000m summits.', 'achievements' => ['22 x 8000m Summits', 'Base Camp Operations Expert'], 'sort_order' => 8],
            ['name' => 'Ang Tshering Sherpa', 'title' => 'Senior Climbing Guide', 'slug' => 'ang-tshering', 'role' => 'guide', 'bio' => 'Seven Summits Guide with 10 x 8000m summits.', 'achievements' => ['10 x 8000m Summits', 'Seven Summits Guide'], 'sort_order' => 9],
        ];

        foreach (array_merge($directors, $guides) as $data) {
            TeamMember::create($data);
        }
    }
}
