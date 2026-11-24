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
        Schema::create('forum_post_reports', function (Blueprint $table) {
            $table->id();

            // Postingan yang dilaporkan
            $table->foreignId('forum_post_id')
                ->constrained('forum_posts')
                ->cascadeOnDelete();

            // User yang mengirim laporan
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Alasan laporan
            $table->enum('reason', [
                'spam',
                'harassment',
                'inappropriate',
                'other',
            ]);

            // Penjelasan tambahan (opsional)
            $table->text('description')->nullable();

            // Status penanganan laporan
            $table->enum('status', [
                'pending',
                'reviewed',
                'rejected',
            ])->default('pending');

            // Admin yang menangani laporan
            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Waktu penanganan
            $table->timestamp('reviewed_at')->nullable();

            $table->timestamps();

            // Satu User hanya boleh melaporkan
            // postingan yang sama satu kali
            $table->unique([
                'forum_post_id',
                'user_id',
            ]);

            // Mempercepat filter laporan Admin
            $table->index([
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
        Schema::dropIfExists('forum_post_reports');
    }
};
