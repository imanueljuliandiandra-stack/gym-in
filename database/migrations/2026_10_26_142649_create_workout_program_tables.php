<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Program latihan yang dibuat Admin
        Schema::create('workout_programs', function (Blueprint $table) {
            $table->id();

            $table->string('name', 150);

            // gym atau home
            $table->string('workout_location', 20);

            // 3, 5, atau 6 hari dalam seminggu
            $table->unsignedTinyInteger('days_per_week');

            $table->text('description')->nullable();

            $table->boolean('is_active')->default(false);

            $table->timestamps();
        });

        // 2. Sesi latihan di dalam program
        Schema::create('workout_program_days', function (Blueprint $table) {
            $table->id();

            $table->foreignId('workout_program_id')
                ->constrained('workout_programs')
                ->cascadeOnDelete();

            // Urutan sesi: 1, 2, 3, dst.
            $table->unsignedTinyInteger('session_order');

            // full_body, push, pull, legs, upper, lower
            $table->string('workout_type', 30);

            $table->string('name', 100)->nullable();

            $table->timestamps();

            $table->unique([
                'workout_program_id',
                'session_order'
            ], 'unique_program_session');
        });

        // 3. Gerakan dalam setiap sesi latihan
        Schema::create('workout_program_day_exercises', function (Blueprint $table) {
            $table->id();

            $table->foreignId('workout_program_day_id')
                ->constrained('workout_program_days')
                ->cascadeOnDelete();

            $table->foreignId('exercise_id')
                ->constrained('exercises')
                ->restrictOnDelete();

            $table->unsignedTinyInteger('sets')->default(3);

            // Contoh: 8-12 atau 10
            $table->string('repetitions', 30)->default('8-12');

            $table->unsignedSmallInteger('rest_seconds')
                ->default(90);

            $table->unsignedSmallInteger('sort_order')
                ->default(1);

            $table->timestamps();

            $table->unique([
                'workout_program_day_id',
                'exercise_id'
            ], 'unique_day_exercise');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workout_program_day_exercises');
        Schema::dropIfExists('workout_program_days');
        Schema::dropIfExists('workout_programs');
    }
};
