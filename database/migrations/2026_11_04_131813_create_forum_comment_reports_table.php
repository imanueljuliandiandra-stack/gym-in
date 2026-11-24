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
        Schema::create('forum_comment_reports', function (Blueprint $table) {
            $table->id();

            // Komentar yang dilaporkan
            $table->foreignId('forum_comment_id')
                ->constrained('forum_comments')
                ->cascadeOnDelete();

            // User yang melaporkan komentar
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

            // Waktu laporan ditangani
            $table->timestamp('reviewed_at')->nullable();

            $table->timestamps();

            // Satu User hanya boleh melaporkan
            // komentar yang sama satu kali
            $table->unique([
                'forum_comment_id',
                'user_id',
            ]);

            // Mempercepat daftar laporan Admin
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
        Schema::dropIfExists('forum_comment_reports');
    }
};
