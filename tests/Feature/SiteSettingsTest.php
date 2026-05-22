<?php

namespace Tests\Feature;

use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteSettingsTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_homepage_shows_default_why_choose_us_settings(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('Personal Attention');
        $response->assertSee('Because We Genuinely Care');
        $response->assertSee('Premium Experience');
        $response->assertSee('Exclusive & Private Expeditions');
        $response->assertSee('Unparalleled Leadership');
        $response->assertSee('Safety Through Self-Sufficiency');
    }

    public function test_homepage_shows_custom_why_choose_us_settings_when_configured(): void
    {
        // Set custom values in the database
        Setting::setValue('why_feature1_badge', 'Custom Personal Attention Badge');
        Setting::setValue('why_feature1_title', 'Custom Personal Attention Title');
        Setting::setValue('why_feature3_badge', 'Custom Premium Badge');
        Setting::setValue('why_feature3_title', 'Custom Premium Title');
        Setting::setValue('why_leadership_title', 'Custom Leadership Title');
        Setting::setValue('why_safety_title', 'Custom Safety Title');

        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('Custom Personal Attention Badge');
        $response->assertSee('Custom Personal Attention Title');
        $response->assertSee('Custom Premium Badge');
        $response->assertSee('Custom Premium Title');
        $response->assertSee('Custom Leadership Title');
        $response->assertSee('Custom Safety Title');
    }
}
