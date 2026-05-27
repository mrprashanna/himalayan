<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Create expedition_categories table
        Schema::create('expedition_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // 2. Add foreign key to expeditions table
        Schema::table('expeditions', function (Blueprint $table) {
            $table->foreignId('expedition_category_id')->nullable()->constrained('expedition_categories')->nullOnDelete();
        });

        // 3. Migrate existing expedition categories
        $existingExpCategories = DB::table('expeditions')->distinct()->pluck('category');
        foreach ($existingExpCategories as $catName) {
            if (empty($catName)) continue;
            
            $slug = Str::slug($catName);
            
            // Check if it already exists to avoid duplicate constraint errors
            $existingId = DB::table('expedition_categories')->where('slug', $slug)->value('id');
            if ($existingId) {
                $categoryId = $existingId;
            } else {
                $categoryId = DB::table('expedition_categories')->insertGetId([
                    'name' => $catName,
                    'slug' => $slug,
                    'is_active' => true,
                    'sort_order' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('expeditions')
                ->where('category', $catName)
                ->update(['expedition_category_id' => $categoryId]);
        }

        // 4. Create blog_categories table
        Schema::create('blog_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // 5. Add foreign key to blog_posts table
        Schema::table('blog_posts', function (Blueprint $table) {
            $table->foreignId('blog_category_id')->nullable()->constrained('blog_categories')->nullOnDelete();
        });

        // 6. Migrate existing blog categories
        $existingBlogCategories = DB::table('blog_posts')->distinct()->pluck('category');
        foreach ($existingBlogCategories as $catName) {
            if (empty($catName)) continue;
            
            $slug = Str::slug($catName);
            
            $existingId = DB::table('blog_categories')->where('slug', $slug)->value('id');
            if ($existingId) {
                $categoryId = $existingId;
            } else {
                $categoryId = DB::table('blog_categories')->insertGetId([
                    'name' => $catName,
                    'slug' => $slug,
                    'is_active' => true,
                    'sort_order' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('blog_posts')
                ->where('category', $catName)
                ->update(['blog_category_id' => $categoryId]);
        }
    }

    public function down(): void
    {
        Schema::table('expeditions', function (Blueprint $table) {
            $table->dropForeign(['expedition_category_id']);
            $table->dropColumn('expedition_category_id');
        });

        Schema::dropIfExists('expedition_categories');

        Schema::table('blog_posts', function (Blueprint $table) {
            $table->dropForeign(['blog_category_id']);
            $table->dropColumn('blog_category_id');
        });

        Schema::dropIfExists('blog_categories');
    }
};
