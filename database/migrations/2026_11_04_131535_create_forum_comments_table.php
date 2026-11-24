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
        Schema::create('forum_comments', function (Blueprint $table) {
            $table->id();

            // Postingan yang dikomentari
            $table->foreignId('forum_post_id')
                ->constrained('forum_posts')
                ->cascadeOnDelete();

            // User yang menulis komentar
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Isi komentar
            $table->text('content');

            // Status moderasi komentar
            $table->enum('status', [
                'published',
                'hidden',
            ])->default('published');

            $table->timestamps();

            // Mempercepat pengambilan komentar
            $table->index([
                'forum_post_id',
                'status',
                'created_at',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('forum_comments');
    }
};
