<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan data Pause & Resume ke Workout Session.
     */
    public function up(): void
    {
        Schema::table('workout_sessions', function (Blueprint $table) {

            // Menandakan sesi sedang dijeda.
            $table->boolean('is_paused')
                ->default(false);

            // Waktu saat sesi mulai dijeda.
            $table->timestamp('paused_at')
                ->nullable();

            // Total durasi jeda dalam detik.
            $table->unsignedInteger('total_paused_seconds')
                ->default(0);

        });
    }

    /**
     * Hapus kolom jika migration di-rollback.
     */
    public function down(): void
    {
        Schema::table('workout_sessions', function (Blueprint $table) {

            $table->dropColumn([
                'is_paused',
                'paused_at',
                'total_paused_seconds',
            ]);

        });
    }
};
