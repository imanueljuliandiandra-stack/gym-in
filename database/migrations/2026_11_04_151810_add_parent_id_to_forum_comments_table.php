<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan hubungan komentar induk dan balasan.
     */
    public function up(): void
    {
        Schema::table('forum_comments', function (Blueprint $table) {

            $table->foreignId('parent_id')
                ->nullable()
                ->after('user_id')
                ->constrained('forum_comments')
                ->nullOnDelete();

            $table->index([
                'forum_post_id',
                'parent_id',
                'status',
            ], 'forum_comments_thread_index');

        });
    }

    /**
     * Mengembalikan struktur tabel seperti semula.
     */
    public function down(): void
    {
        Schema::table('forum_comments', function (Blueprint $table) {

            $table->dropIndex('forum_comments_thread_index');

            $table->dropConstrainedForeignId('parent_id');

        });
    }
};
