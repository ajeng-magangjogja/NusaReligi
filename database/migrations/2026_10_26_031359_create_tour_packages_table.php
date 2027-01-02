<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tour_packages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('category')->nullable(); // keluarga, rombongan, mandiri, open-trip
            $table->string('image')->nullable();
            $table->text('description')->nullable();
            $table->text('itinerary')->nullable();
            $table->string('duration')->nullable();
            $table->decimal('price', 12, 2)->nullable();
            $table->text('facilities')->nullable();
            $table->text('exclusions')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tour_packages');
    }
};