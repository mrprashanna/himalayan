<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('treks', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category'); // Popular, Off the Beaten Path, etc.
            $table->string('duration');
            $table->string('altitude');
            $table->string('difficulty');
            $table->decimal('price', 10, 2);
            $table->string('price_display')->nullable();
            $table->string('season')->nullable();
            $table->string('group_size')->nullable();
            $table->string('tagline')->nullable();
            $table->text('overview')->nullable();
            $table->string('gradient')->nullable();
            $table->boolean('featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('treks');
    }
};
