<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\ActivityCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActivityTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_activities_index_page_loads_successfully(): void
    {
        $response = $this->get(route('activities.index'));

        $response->assertStatus(200);
        $response->assertSee('Adventures & Tours', false);
    }

    public function test_activity_detail_page_loads_successfully_for_active_activity(): void
    {
        $category = ActivityCategory::create([
            'name' => 'Test Category',
            'slug' => 'test-category',
            'is_active' => true,
        ]);

        $activity = Activity::create([
            'activity_category_id' => $category->id,
            'title' => 'Test Activity Name',
            'slug' => 'test-activity-name',
            'duration' => '2 Hours',
            'difficulty' => 'Easy',
            'price' => 50.00,
            'is_active' => true,
            'featured' => true,
            'overview' => 'This is a test activity overview.',
        ]);

        $response = $this->get(route('activities.show', $activity->slug));

        $response->assertStatus(200);
        $response->assertSee('Test Activity Name');
        $response->assertSee('This is a test activity overview.');
    }

    public function test_activity_detail_page_returns_404_for_inactive_activity(): void
    {
        $category = ActivityCategory::create([
            'name' => 'Test Category',
            'slug' => 'test-category',
            'is_active' => true,
        ]);

        $activity = Activity::create([
            'activity_category_id' => $category->id,
            'title' => 'Inactive Activity',
            'slug' => 'inactive-activity',
            'duration' => '2 Hours',
            'difficulty' => 'Easy',
            'price' => 50.00,
            'is_active' => false,
            'overview' => 'This is an inactive test activity.',
        ]);

        $response = $this->get(route('activities.show', $activity->slug));

        $response->assertStatus(404);
    }
}