<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('food_logs', function (Blueprint $table) {
            $table->id();

            // Pemilik catatan makanan
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Referensi katalog makanan (opsional)
            $table->foreignId('food_id')
                ->nullable()
                ->constrained('foods')
                ->nullOnDelete();

            // Nama makanan saat dicatat
            $table->string('food_name');

            // Jenis waktu makan
            $table->enum('meal_type', [
                'breakfast',
                'lunch',
                'dinner',
                'snack',
            ]);

            // Tanggal konsumsi berdasarkan waktu lokal User
            $table->date('consumed_date');

            // Berat makanan dalam gram
            $table->decimal('grams', 10, 2);

            // Salinan total nutrisi pada saat pencatatan
            $table->decimal('calories', 10, 2);
            $table->decimal('protein_g', 10, 2)->default(0);
            $table->decimal('carbs_g', 10, 2)->default(0);
            $table->decimal('fat_g', 10, 2)->default(0);
            $table->decimal('fiber_g', 10, 2)->default(0);

            // Asal data
            $table->enum('source', [
                'catalog',
                'manual',
            ])->default('catalog');

            $table->timestamps();

            // Mempercepat pencarian riwayat harian User
            $table->index([
                'user_id',
                'consumed_date',
            ]);

            $table->index([
                'user_id',
                'food_id',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('food_logs');
    }
};
