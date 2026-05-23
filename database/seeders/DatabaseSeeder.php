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
        // Create admin user for Filament
        User::create([
            'name' => 'Admin',
            'email' => 'admin@himalayanexploreline.com',
            'password' => Hash::make('password'),
        ]);

        // Seed all domain data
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
