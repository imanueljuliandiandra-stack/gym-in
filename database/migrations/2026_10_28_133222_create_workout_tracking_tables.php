<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // SESI LATIHAN USER
        Schema::create('workout_sessions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('workout_program_day_id')
                ->nullable()
                ->constrained('workout_program_days')
                ->nullOnDelete();

            $table->string('name', 150);
            $table->string('workout_location', 20);

            $table->string('status', 20)->default('in_progress');

            $table->timestamp('started_at')->nullable();
            $table->timestamp('ended_at')->nullable();

            $table->unsignedInteger('duration_seconds')->default(0);

            $table->timestamps();

            $table->index(['user_id', 'status']);
        });

        // GERAKAN DALAM SESI
        Schema::create('workout_session_exercises', function (Blueprint $table) {
            $table->id();

            $table->foreignId('workout_session_id')
                ->constrained('workout_sessions')
                ->cascadeOnDelete();

            $table->foreignId('exercise_id')
                ->nullable()
                ->constrained('exercises')
                ->nullOnDelete();

            $table->string('exercise_name', 150);

            $table->unsignedSmallInteger('sort_order')->default(1);

            $table->timestamps();
        });

        // SET LATIHAN
        Schema::create('workout_session_sets', function (Blueprint $table) {
            $table->id();

            $table->foreignId('workout_session_exercise_id')
                ->constrained('workout_session_exercises')
                ->cascadeOnDelete();

            $table->unsignedTinyInteger('set_number');

            $table->unsignedSmallInteger('repetitions')->nullable();

            $table->decimal('weight_kg', 7, 2)->nullable();

            $table->boolean('is_completed')->default(false);

            $table->timestamp('completed_at')->nullable();

            $table->timestamps();

            $table->unique(
                ['workout_session_exercise_id', 'set_number'],
                'unique_workout_session_set'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workout_session_sets');
        Schema::dropIfExists('workout_session_exercises');
        Schema::dropIfExists('workout_sessions');
    }
};
