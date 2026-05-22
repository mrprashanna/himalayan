<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('activity_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('activity_category_id')->nullable()->constrained('activity_categories')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('duration');
            $table->string('difficulty');
            $table->decimal('price', 10, 2);
            $table->string('currency', 3)->default('USD');
            $table->string('price_display')->nullable();
            $table->string('season')->nullable();
            $table->string('group_size')->nullable();
            $table->string('tagline')->nullable();
            $table->text('overview')->nullable();
            $table->string('gradient')->nullable();
            $table->string('featured_image')->nullable();
            $table->json('requirements')->nullable();
            $table->json('gallery')->nullable();
            
            // Visibility and Sort Order
            $table->boolean('featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);

            // SEO Settings
            $table->string('meta_title', 70)->nullable();
            $table->string('meta_description', 160)->nullable();
            $table->string('meta_keywords')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activities');
        Schema::dropIfExists('activity_categories');
    }
};
