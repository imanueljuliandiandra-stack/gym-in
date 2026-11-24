<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel riwayat berat badan.
     */
    public function up(): void
    {
        Schema::create('weight_logs', function (Blueprint $table) {
            $table->id();

            // Pemilik catatan berat badan
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Berat badan dalam kilogram
            $table->decimal('weight_kg', 5, 2);

            // Tanggal penimbangan
            $table->date('recorded_date');

            // Catatan pribadi (opsional)
            $table->text('notes')->nullable();

            $table->timestamps();

            // Mempercepat pencarian riwayat User
            $table->index([
                'user_id',
                'recorded_date',
            ]);

            // Satu User hanya punya satu catatan per tanggal
            $table->unique([
                'user_id',
                'recorded_date',
            ]);
        });
    }

    /**
     * Menghapus tabel jika migration di-rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('weight_logs');
    }
};
