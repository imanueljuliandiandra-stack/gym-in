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
        Schema::create('forum_likes', function (Blueprint $table) {
            $table->id();

            // Postingan yang mendapatkan like
            $table->foreignId('forum_post_id')
                ->constrained('forum_posts')
                ->cascadeOnDelete();

            // User yang memberikan like
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Waktu like dibuat dan diperbarui
            $table->timestamps();

            // Satu User hanya boleh like satu kali
            // pada setiap postingan
            $table->unique([
                'forum_post_id',
                'user_id',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('forum_likes');
    }
};
