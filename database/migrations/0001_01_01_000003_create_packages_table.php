<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description');
            $table->text('facilities')->nullable(); // JSON atau text daftar fasilitas
            $table->text('itinerary')->nullable();  // JSON agenda kegiatan
            $table->decimal('price_per_person', 12, 2);
            $table->integer('min_persons')->default(10);
            $table->integer('max_persons')->default(50);
            $table->integer('duration_hours')->default(4);
            $table->string('image')->nullable();
            $table->enum('category', ['edukasi', 'petualangan', 'keluarga', 'budaya', 'premium'])->default('edukasi');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};