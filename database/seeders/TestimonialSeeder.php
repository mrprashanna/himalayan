<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $testimonials = [
            ['quote' => 'The team\'s expertise and attention to safety made my Everest dream a reality. Every step of the journey was meticulously planned.', 'name' => 'James Richardson', 'expedition' => 'Everest Expedition', 'year' => '2025', 'rating' => 5, 'sort_order' => 1],
            ['quote' => 'What sets HEL apart is their genuine care for each client. The Sherpa team became like family during our K2 expedition.', 'name' => 'Sarah Mitchell', 'expedition' => 'K2 Expedition', 'year' => '2024', 'rating' => 5, 'sort_order' => 2],
            ['quote' => 'From the initial consultation to standing on the summit of Kilimanjaro, the entire experience was world-class.', 'name' => 'Michael Torres', 'expedition' => 'Kilimanjaro', 'year' => '2025', 'rating' => 5, 'sort_order' => 3],
            ['quote' => 'The personalized preparation and guidance transformed my fitness. I felt stronger at altitude than I ever thought possible.', 'name' => 'Emily Watson', 'expedition' => 'Manaslu Expedition', 'year' => '2024', 'rating' => 5, 'sort_order' => 4],
            ['quote' => 'Professional, safe, and absolutely unforgettable. My Aconcagua summit was the highlight of my life.', 'name' => 'David Park', 'expedition' => 'Aconcagua', 'year' => '2025', 'rating' => 5, 'sort_order' => 5],
            ['quote' => 'The guides\' technical expertise on Ama Dablam was extraordinary. I always felt safe even on the most exposed sections.', 'name' => 'Lisa Anderson', 'expedition' => 'Ama Dablam', 'year' => '2024', 'rating' => 5, 'sort_order' => 6],
            ['quote' => 'This wasn\'t just a climb—it was a life-changing experience. The camaraderie and support were beyond exceptional.', 'name' => 'Robert Chen', 'expedition' => 'Everest Expedition', 'year' => '2025', 'rating' => 5, 'sort_order' => 7],
            ['quote' => 'I\'ve used many expedition companies but HEL\'s Sherpa team, logistics, and safety protocols are in a league of their own.', 'name' => 'Anna Kowalski', 'expedition' => 'Lhotse Expedition', 'year' => '2024', 'rating' => 5, 'sort_order' => 8],
            ['quote' => 'The EBC trek exceeded all expectations. Stunning scenery, comfortable lodges, and knowledgeable guides throughout.', 'name' => 'Thomas Wright', 'expedition' => 'EBC Trek', 'year' => '2025', 'rating' => 5, 'sort_order' => 9],
            ['quote' => 'From gear advice to acclimatization schedules, every detail was perfected. Truly a premium mountain experience.', 'name' => 'Maria Gonzalez', 'expedition' => 'Elbrus', 'year' => '2025', 'rating' => 5, 'sort_order' => 10],
        ];

        foreach ($testimonials as $data) {
            Testimonial::create($data);
        }
    }
}
