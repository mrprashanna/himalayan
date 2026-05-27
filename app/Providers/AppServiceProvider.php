<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Force HTTPS in production (Railway serves via HTTPS reverse proxy)
        if (app()->environment('production')) {
            URL::forceScheme('https');
        }

        // View composer for dynamic trekking, activities, and blog categories/sub-items in navbar
        view()->composer('layouts.partials.navbar', function ($view) {
            $view->with('trekCategories', \App\Models\TrekCategory::with(['treks' => function ($query) {
                $query->active()->ordered();
            }])->active()->ordered()->get());

            $view->with('activityCategories', \App\Models\ActivityCategory::with(['activities' => function ($query) {
                $query->active()->ordered();
            }])->active()->ordered()->get());

            $view->with('blogCategories', \App\Models\BlogCategory::with(['blogPosts' => function ($query) {
                $query->published()->latest('published_at');
            }])->active()->ordered()->get());
        });
    }
}
