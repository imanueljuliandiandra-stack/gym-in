<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('forum_posts', function (Blueprint $table) {
            $table->id();

            // User yang membuat postingan
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Isi postingan (boleh kosong jika ada gambar)
            $table->text('content')->nullable();

            // Lokasi gambar yang diunggah (maksimal 1 gambar)
            $table->string('image_path')->nullable();

            // Status untuk moderasi Admin
            $table->enum('status', [
                'published',
                'hidden',
            ])->default('published');

            $table->timestamps();

            // Mempercepat pengambilan postingan terbaru
            $table->index(['status', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('forum_posts');
    }
};
