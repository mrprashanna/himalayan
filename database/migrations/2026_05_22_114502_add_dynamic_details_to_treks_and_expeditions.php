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
        Schema::table('treks', function (Blueprint $table) {
            $table->json('itinerary')->nullable();
            $table->json('included')->nullable();
            $table->json('not_included')->nullable();
            $table->json('requirements')->nullable();
            $table->json('gallery')->nullable();
        });

        Schema::table('expeditions', function (Blueprint $table) {
            $table->json('included')->nullable();
            $table->json('not_included')->nullable();
            $table->json('requirements')->nullable();
            $table->json('gallery')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('treks', function (Blueprint $table) {
            $table->dropColumn(['itinerary', 'included', 'not_included', 'requirements', 'gallery']);
        });

        Schema::table('expeditions', function (Blueprint $table) {
            $table->dropColumn(['included', 'not_included', 'requirements', 'gallery']);
        });
    }
};
