<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // Stats
            ['key' => 'stat_years_experience', 'value' => '30', 'group' => 'stats'],
            ['key' => 'stat_years_suffix', 'value' => '+', 'group' => 'stats'],
            ['key' => 'stat_years_label', 'value' => 'Years of Combined Experience', 'group' => 'stats'],

            ['key' => 'stat_clients', 'value' => '500', 'group' => 'stats'],
            ['key' => 'stat_clients_suffix', 'value' => '+', 'group' => 'stats'],
            ['key' => 'stat_clients_label', 'value' => 'Clients Successfully Guided', 'group' => 'stats'],

            ['key' => 'stat_success_rate', 'value' => '94', 'group' => 'stats'],
            ['key' => 'stat_success_rate_suffix', 'value' => '%', 'group' => 'stats'],
            ['key' => 'stat_success_rate_label', 'value' => 'Overall Summit Success Rate', 'group' => 'stats'],

            ['key' => 'stat_summits', 'value' => '1200', 'group' => 'stats'],
            ['key' => 'stat_summits_suffix', 'value' => '+', 'group' => 'stats'],
            ['key' => 'stat_summits_label', 'value' => 'Successful Summits', 'group' => 'stats'],

            // Contact
            ['key' => 'contact_email', 'value' => 'info@himalayanexploreline.com', 'group' => 'contact'],
            ['key' => 'contact_phone', 'value' => '+977-1-4XXXXXX', 'group' => 'contact'],
            ['key' => 'contact_whatsapp', 'value' => '+977-98XXXXXXXX', 'group' => 'contact'],
            ['key' => 'contact_address', 'value' => 'Thamel, Kathmandu, Nepal', 'group' => 'contact'],

            // Social
            ['key' => 'social_facebook', 'value' => 'https://facebook.com/himalayanexploreline', 'group' => 'social'],
            ['key' => 'social_instagram', 'value' => 'https://instagram.com/himalayanexploreline', 'group' => 'social'],
            ['key' => 'social_youtube', 'value' => 'https://youtube.com/himalayanexploreline', 'group' => 'social'],
            ['key' => 'social_twitter', 'value' => 'https://twitter.com/helexpeditions', 'group' => 'social'],
        ];

        foreach ($settings as $data) {
            Setting::create($data);
        }
    }
}
