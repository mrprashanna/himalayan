<?php

namespace Database\Seeders;

use App\Models\GalleryItem;
use Illuminate\Database\Seeder;

class GalleryItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            // Image Gallery Items
            [
                'title' => 'Everest Base Camp Trek',
                'type' => 'image',
                'image_path' => 'gallery/01KS7RRCB1N0GGP97Q4E906SC1.webp',
                'video_url' => null,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Climbing Ama Dablam',
                'type' => 'image',
                'image_path' => 'gallery/01KS7RRCB48JGP02XMCQ7RYW0X.jpeg',
                'video_url' => null,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Summit Day on Manaslu',
                'type' => 'image',
                'image_path' => 'gallery/01KS7RRCB8VNQBQVP80YZ13S6P.jpg',
                'video_url' => null,
                'is_active' => true,
                'sort_order' => 3,
            ],

            // Video Gallery Items (YouTube links)
            [
                'title' => 'Everest Expedition - The Summit Push',
                'type' => 'video',
                'image_path' => null,
                'video_url' => 'https://www.youtube.com/watch?v=d_k8S-L8s_E',
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'title' => 'Trekking through Khumbu Valley',
                'type' => 'video',
                'image_path' => null,
                'video_url' => 'https://www.youtube.com/watch?v=H74S9LhGisE',
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'title' => 'Manaslu Summit Drone Footage',
                'type' => 'video',
                'image_path' => null,
                'video_url' => 'https://youtu.be/4t_oW6tPZ8w',
                'is_active' => true,
                'sort_order' => 6,
            ],
        ];

        foreach ($items as $item) {
            GalleryItem::create($item);
        }
    }
}
