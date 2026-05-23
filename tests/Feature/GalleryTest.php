<?php

namespace Tests\Feature;

use App\Models\GalleryItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GalleryTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    /**
     * Test the gallery index page renders successfully and displays correct details.
     */
    public function test_gallery_page_loads_successfully_and_lists_active_items(): void
    {
        // Add an active image and an active video
        $activeImage = GalleryItem::create([
            'title' => 'Stunning Everest Photo',
            'type' => 'image',
            'image_path' => 'gallery/everest.jpg',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $activeVideo = GalleryItem::create([
            'title' => 'Ama Dablam Dispatch Video',
            'type' => 'video',
            'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'is_active' => true,
            'sort_order' => 2,
        ]);

        // Add an inactive image
        $inactiveImage = GalleryItem::create([
            'title' => 'Secret Inactive Photo',
            'type' => 'image',
            'image_path' => 'gallery/secret.jpg',
            'is_active' => false,
            'sort_order' => 3,
        ]);

        $response = $this->get(route('gallery'));

        $response->assertStatus(200);

        // Assert that we see active items
        $response->assertSee('Stunning Everest Photo');
        $response->assertSee('Ama Dablam Dispatch Video');
        // And see the correct YouTube embed URL
        $response->assertSee('https://www.youtube.com/embed/dQw4w9WgXcQ');

        // Assert that we do NOT see the inactive item
        $response->assertDontSee('Secret Inactive Photo');
    }

    /**
     * Test that YouTube embed URLs parse correctly under different URL structures.
     */
    public function test_youtube_embed_url_parsing(): void
    {
        $urls = [
            'https://www.youtube.com/watch?v=d_k8S-L8s_E' => 'https://www.youtube.com/embed/d_k8S-L8s_E',
            'https://youtu.be/H74S9LhGisE' => 'https://www.youtube.com/embed/H74S9LhGisE',
            'https://youtube.com/embed/4t_oW6tPZ8w' => 'https://www.youtube.com/embed/4t_oW6tPZ8w',
            'https://www.youtube.com/watch?v=dQw4w9WgXcQ&feature=share' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
        ];

        foreach ($urls as $inputUrl => $expectedEmbedUrl) {
            $item = new GalleryItem(['video_url' => $inputUrl]);
            $this->assertEquals($expectedEmbedUrl, $item->youtube_embed_url);
        }
    }
}
