<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('workout_schedules', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // 1 = Senin, 7 = Minggu
            $table->unsignedTinyInteger('day_of_week');

            // Jenis latihan pada hari tersebut
            $table->enum('workout_type', [
                'full_body',
                'push',
                'pull',
                'legs',
                'upper',
                'lower'
            ]);

            // Tempat latihan
            $table->enum('workout_location', [
                'gym',
                'home'
            ]);

            $table->timestamps();

            // Satu jadwal latihan per hari untuk tiap user
            $table->unique(['user_id', 'day_of_week']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workout_schedules');
    }
};
