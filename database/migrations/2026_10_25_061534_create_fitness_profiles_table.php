<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fitness_profiles', function (Blueprint $table) {
            $table->id();

            // Setiap profil milik satu pengguna
            $table->foreignId('user_id')
                ->unique()
                ->constrained()
                ->cascadeOnDelete();

            // Data tubuh
            $table->unsignedTinyInteger('age');
            $table->enum('gender', ['male', 'female']);
            $table->decimal('height_cm', 5, 2);
            $table->decimal('weight_kg', 5, 2);

            // Tingkat aktivitas harian
            $table->enum('activity_level', [
                'sedentary',
                'light',
                'moderate',
                'high'
            ]);

            // Tujuan fitness
            $table->enum('goal', [
                'bulking',
                'cutting',
                'maintenance'
            ]);

            // Target berat badan (opsional)
            $table->decimal('target_weight_kg', 5, 2)
                ->nullable();

            // Lokasi latihan
            $table->enum('workout_location', [
                'gym',
                'home'
            ]);

            // Jumlah latihan per minggu
            $table->unsignedTinyInteger('workout_days_per_week');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fitness_profiles');
    }
};
