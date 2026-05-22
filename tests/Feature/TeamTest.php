<?php

namespace Tests\Feature;

use App\Models\TeamMember;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeamTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_team_page_loads_successfully(): void
    {
        $response = $this->get(route('team'));

        $response->assertStatus(200);
        $response->assertSee('The Leaders Behind Every Summit');
    }

    public function test_team_page_shows_directors_and_guides_case_insensitively(): void
    {
        // Clear existing team members to test explicitly
        TeamMember::query()->delete();

        // Create team member with mixed-case roles
        TeamMember::create([
            'name' => 'John Director',
            'title' => 'Executive Director',
            'slug' => 'john-director',
            'role' => 'Director', // Capitalized
            'is_active' => true,
            'achievements' => [],
        ]);

        TeamMember::create([
            'name' => 'Jane Guide',
            'title' => 'Senior Guide',
            'slug' => 'jane-guide',
            'role' => 'GUIDE', // Uppercase
            'is_active' => true,
            'achievements' => ['First Aid', '10 Peaks'],
        ]);

        $response = $this->get(route('team'));

        $response->assertStatus(200);
        $response->assertSee('John Director');
        $response->assertSee('Jane Guide');
    }
}
