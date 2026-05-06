<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TrainingController extends Controller
{
    public function index()
    {
        $programmes = [
            [
                'title' => 'Foundation Mountaineering Course',
                'slug' => 'foundation-mountaineering',
                'duration' => '5 Days',
                'level' => 'Beginner',
                'price' => '$950',
                'description' => 'Learn the fundamentals of mountaineering including rope skills, crampon technique, ice axe arrest, glacier travel, and basic navigation. Perfect preparation for your first high-altitude trek or peak.',
                'gradient' => 'from-blue-800 to-indigo-900',
            ],
            [
                'title' => 'Advanced Climbing Skills',
                'slug' => 'advanced-climbing',
                'duration' => '7 Days',
                'level' => 'Intermediate',
                'price' => '$1,500',
                'description' => 'Develop technical climbing abilities including lead climbing on ice and rock, crevasse rescue, advanced rope systems, and high-altitude decision making. Ideal for 6000m+ aspirants.',
                'gradient' => 'from-teal-800 to-cyan-900',
            ],
            [
                'title' => 'Hypoxic Training Programme',
                'slug' => 'hypoxic',
                'duration' => '4 Weeks',
                'level' => 'All Levels',
                'price' => '$2,200',
                'description' => 'Our state-of-the-art altitude simulation training uses controlled hypoxic environments to prepare your body for high altitude. Includes blood oxygen monitoring, fitness assessments, and personalized training plans.',
                'gradient' => 'from-violet-800 to-purple-900',
            ],
            [
                'title' => 'Expedition Leadership Course',
                'slug' => 'expedition-leadership',
                'duration' => '10 Days',
                'level' => 'Advanced',
                'price' => '$2,800',
                'description' => 'A comprehensive programme for aspiring expedition leaders. Covers team management, weather interpretation, risk assessment, emergency protocols, logistics planning, and communication systems.',
                'gradient' => 'from-amber-800 to-orange-900',
            ],
            [
                'title' => 'Winter Skills Intensive',
                'slug' => 'winter-skills',
                'duration' => '5 Days',
                'level' => 'Intermediate',
                'price' => '$1,200',
                'description' => 'Master winter mountaineering techniques including ice climbing, avalanche awareness and rescue, winter navigation, and cold-weather survival skills. Essential for high-altitude winter expeditions.',
                'gradient' => 'from-sky-800 to-blue-900',
            ],
            [
                'title' => 'Wilderness First Aid',
                'slug' => 'wilderness-first-aid',
                'duration' => '3 Days',
                'level' => 'All Levels',
                'price' => '$650',
                'description' => 'Learn to manage medical emergencies in remote mountain environments. Covers altitude sickness management, fracture treatment, wound care, evacuation procedures, and improvised medical solutions.',
                'gradient' => 'from-emerald-800 to-green-900',
            ],
        ];

        return view('training.index', compact('programmes'));
    }

    public function hypoxic()
    {
        $programme = [
            'title' => 'Hypoxic Training Programme',
            'tagline' => 'Maximise Your Performance at Altitude',
            'overview' => 'Our hypoxic training programme uses state-of-the-art altitude simulation chambers to prepare your body for the physiological demands of high-altitude mountaineering. By training in controlled low-oxygen environments, your body adapts by producing more red blood cells, improving oxygen delivery to muscles, and increasing overall endurance.',
            'benefits' => [
                'Increased red blood cell production for better oxygen transport',
                'Improved VO2 max and aerobic capacity at altitude',
                'Faster acclimatization during actual expeditions',
                'Reduced risk of Acute Mountain Sickness (AMS)',
                'Enhanced mental clarity and decision-making at altitude',
                'Customized training plans based on your expedition goals',
            ],
            'levels' => [
                ['name' => 'Foundation', 'target' => 'First-time high-altitude trekkers', 'altitude_sim' => 'Up to 4,500m', 'duration' => '2 weeks', 'price' => '$1,200'],
                ['name' => 'Advanced', 'target' => '6000m+ peak aspirants', 'altitude_sim' => 'Up to 6,500m', 'duration' => '3 weeks', 'price' => '$1,800'],
                ['name' => 'Elite', 'target' => '8000m expedition preparation', 'altitude_sim' => 'Up to 8,000m', 'duration' => '4 weeks', 'price' => '$2,500'],
            ],
        ];

        return view('training.hypoxic', compact('programme'));
    }
}
