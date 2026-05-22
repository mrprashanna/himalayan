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
        Schema::create('trek_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::table('treks', function (Blueprint $table) {
            $table->foreignId('trek_category_id')->nullable()->constrained('trek_categories')->nullOnDelete();
        });

        // Migrate existing category data
        $existingCategories = DB::table('treks')->distinct()->pluck('category');

        foreach ($existingCategories as $catName) {
            if (empty($catName)) continue;
            
            $slug = Str::slug($catName);
            
            // Insert category if it doesn't exist
            $categoryId = DB::table('trek_categories')->insertGetId([
                'name' => $catName,
                'slug' => $slug,
                'is_active' => true,
                'sort_order' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Update treks with the new category ID
            DB::table('treks')
                ->where('category', $catName)
                ->update(['trek_category_id' => $categoryId]);
        }
    }

    public function down(): void
    {
        Schema::table('treks', function (Blueprint $table) {
            $table->dropForeign(['trek_category_id']);
            $table->dropColumn('trek_category_id');
        });

        Schema::dropIfExists('trek_categories');
    }
};
