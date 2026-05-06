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
        Schema::table('expeditions', function (Blueprint $table) {
            $table->string('featured_image')->nullable()->after('gradient');
        });

        Schema::table('treks', function (Blueprint $table) {
            $table->string('featured_image')->nullable()->after('gradient');
        });

        Schema::table('blog_posts', function (Blueprint $table) {
            $table->string('featured_image')->nullable()->after('gradient');
        });

        Schema::table('team_members', function (Blueprint $table) {
            $table->string('featured_image')->nullable()->after('gradient');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('expeditions', function (Blueprint $table) {
            $table->dropColumn('featured_image');
        });

        Schema::table('treks', function (Blueprint $table) {
            $table->dropColumn('featured_image');
        });

        Schema::table('blog_posts', function (Blueprint $table) {
            $table->dropColumn('featured_image');
        });

        Schema::table('team_members', function (Blueprint $table) {
            $table->dropColumn('featured_image');
        });
    }
};
