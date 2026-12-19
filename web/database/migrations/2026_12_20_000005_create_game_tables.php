<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Game: Tebak Sapaan dan Sopan atau Tidak?
 * UI memakai tingkat (mudah/sedang/sulit), nyawa, kombo, dan bintang 0–3.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('game_sesi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('jenis', ['tebak_sapaan', 'sopan']);
            $table->enum('tingkat', ['mudah', 'sedang', 'sulit'])->default('mudah');
            $table->integer('skor')->default(0);
            $table->unsignedSmallInteger('benar')->default(0);
            $table->unsignedSmallInteger('jumlah_soal')->default(0);
            $table->unsignedSmallInteger('nyawa_sisa')->nullable();
            $table->unsignedSmallInteger('kombo_terbaik')->default(0);
            $table->unsignedTinyInteger('bintang')->default(0);   // 0–3
            $table->unsignedInteger('xp_didapat')->default(0);
            $table->dateTime('mulai');
            $table->dateTime('selesai')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'jenis']);
        });

        Schema::create('game_jawaban', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_sesi_id')->constrained('game_sesi')->cascadeOnDelete();
            $table->json('soal_json');
            $table->string('jawaban_user', 255)->nullable();
            $table->string('jawaban_benar', 255);
            $table->boolean('benar');
            $table->string('kode_hubungan', 40)->nullable();   // Tebak Sapaan
            $table->string('label_nada', 12)->nullable();      // Sopan atau Tidak?
            $table->unsignedInteger('waktu_ms')->nullable();
            $table->timestamps();

            $table->index('game_sesi_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('game_jawaban');
        Schema::dropIfExists('game_sesi');
    }
};
