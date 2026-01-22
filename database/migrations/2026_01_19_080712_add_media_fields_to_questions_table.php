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
        Schema::table('questions', function (Blueprint $table) {
            // Media fields untuk soal (image sudah ada)
            $table->string('video')->nullable()->after('image'); // Video soal
            $table->string('audio')->nullable()->after('video'); // Audio soal
            
            // Konfigurasi tambahan untuk template tertentu
            $table->integer('time_limit')->nullable()->after('points'); // Timer per soal (detik)
            $table->string('background_music')->nullable()->after('time_limit'); // Background music
            $table->json('sound_effects')->nullable()->after('background_music'); // Sound effects (correct, wrong, etc)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            $table->dropColumn([
                'video',
                'audio',
                'time_limit',
                'background_music',
                'sound_effects'
            ]);
        });
    }
};
