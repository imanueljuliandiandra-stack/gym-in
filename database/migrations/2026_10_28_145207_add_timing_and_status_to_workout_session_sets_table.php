<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan sistem waktu dan status
     * untuk setiap set latihan.
     */
    public function up(): void
    {
        Schema::table('workout_session_sets', function (Blueprint $table) {

            // Status proses setiap set:
            // pending, running, logging, resting, completed
            $table->string('status', 20)
                ->default('pending');

            // Waktu ketika User menekan Mulai Set
            $table->timestamp('started_at')
                ->nullable();

            // Waktu ketika User menekan Selesai Set
            $table->timestamp('ended_at')
                ->nullable();

            // Durasi sebenarnya untuk satu set (detik)
            $table->unsignedInteger('duration_seconds')
                ->nullable();

            // Waktu berakhirnya countdown istirahat
            $table->timestamp('rest_ends_at')
                ->nullable();

        });
    }

    /**
     * Mengembalikan struktur database
     * seperti sebelum migration dijalankan.
     */
    public function down(): void
    {
        Schema::table('workout_session_sets', function (Blueprint $table) {

            $table->dropColumn([
                'status',
                'started_at',
                'ended_at',
                'duration_seconds',
                'rest_ends_at',
            ]);

        });
    }
};
