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
        Schema::table('games', function (Blueprint $table) {
            // Tipe game: 'language' (bisa dimainkan semua kelas) atau 'custom' (khusus kelas tertentu)
            $table->enum('game_type', ['language', 'custom'])->default('language')->after('category');
            
            // Tingkat kelas: null untuk game bahasa (semua kelas), 1-6 untuk game custom
            $table->string('grade_level')->nullable()->after('game_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('games', function (Blueprint $table) {
            $table->dropColumn(['game_type', 'grade_level']);
        });
    }
};
