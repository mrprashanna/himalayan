<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user for Filament if they don't exist
        if (!User::where('email', 'admin@himalayanexploreline.com')->exists()) {
            User::create([
                'name' => 'Admin',
                'email' => 'admin@himalayanexploreline.com',
                'password' => Hash::make('password'),
            ]);
        }

        // Only seed domain data if the database is empty (no treks and expeditions exist)
        if (\App\Models\Trek::count() === 0 && \App\Models\Expedition::count() === 0) {
            $this->call([
                ExpeditionSeeder::class,
                TrekSeeder::class,
                BlogPostSeeder::class,
                TeamMemberSeeder::class,
                TestimonialSeeder::class,
                HeroSlideSeeder::class,
                SettingSeeder::class,
                ActivitySeeder::class,
                GalleryItemSeeder::class,
            ]);
        }
    }
}

