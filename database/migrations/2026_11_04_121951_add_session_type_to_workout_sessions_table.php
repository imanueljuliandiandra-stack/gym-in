
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan jenis Workout Session.
     *
     * program = Program Workout Admin
     * free    = Free Workout
     * manual  = Catat Latihan Manual
     */
    public function up(): void
    {
        Schema::table('workout_sessions', function (Blueprint $table) {
            $table->string('session_type', 20)
                ->default('program')
                ->after('workout_program_day_id');
        });
    }

    /**
     * Batalkan penambahan kolom jika rollback.
     */
    public function down(): void
    {
        Schema::table('workout_sessions', function (Blueprint $table) {
            $table->dropColumn('session_type');
        });
    }
};
