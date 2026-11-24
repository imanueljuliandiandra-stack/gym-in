<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exercises', function (Blueprint $table) {
            $table->id();

            $table->string('name', 150);

            // Kelompok otot utama
            $table->enum('muscle_group', [
                'chest',
                'back',
                'shoulder',
                'tricep',
                'bicep',
                'legs',
                'forearm',
                'abs',
                'glutes'
            ]);

            // Kategori penggunaan gerakan
            $table->enum('workout_location', [
                'gym',
                'home',
                'both'
            ]);

            $table->string('equipment')->nullable();

            // Panduan teknik gerakan
            $table->text('description')->nullable();
            $table->text('instructions')->nullable();

            // Path file media, bukan isi gambar/video
            $table->string('image_path')->nullable();
            $table->string('video_path')->nullable();

            // Durasi istirahat default dalam detik
            $table->unsignedSmallInteger('rest_seconds')
                ->default(120);

            // Gerakan disiapkan Admin sebelum dipublikasikan
            $table->enum('status', [
                'draft',
                'published',
                'archived'
            ])->default('draft');

            $table->timestamps();

            // Mencegah nama gerakan yang persis sama
            $table->unique('name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exercises');
    }
};
