<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Gamifikasi (lencana, misi harian, xp_log) + log_ai.
 * Bentuk lencana & misi mengikuti resources/js/akun.js.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lencana', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 40)->unique();
            $table->string('nama', 80);
            $table->string('deskripsi', 255);
            $table->json('syarat_json');          // {"jenis":"pohon","target":1}
            $table->string('ikon', 60);
            $table->timestamps();
        });

        Schema::create('user_lencana', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lencana_id')->constrained('lencana')->cascadeOnDelete();
            $table->dateTime('didapat_pada');

            $table->primary(['user_id', 'lencana_id']);
        });

        Schema::create('misi_harian', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->string('jenis', 40);            // tanya, simpan, benar, tebak, sopan, kombo, sapa, adat, kamus
            $table->string('judul', 150);
            $table->unsignedSmallInteger('target');
            $table->unsignedSmallInteger('xp');
            $table->string('tingkat', 10)->nullable();
            $table->timestamps();

            // 3 misi per tanggal, satu per jenis
            $table->unique(['tanggal', 'jenis']);
        });

        Schema::create('user_misi', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('misi_harian_id')->constrained('misi_harian')->cascadeOnDelete();
            $table->unsignedSmallInteger('progres')->default(0);
            $table->dateTime('selesai_pada')->nullable();

            $table->primary(['user_id', 'misi_harian_id']);
        });

        Schema::create('xp_log', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('sumber', ['game', 'tanya', 'misi', 'simpan_pohon', 'kamus', 'sapa']);
            $table->integer('jumlah');
            $table->timestamps();

            $table->index('user_id');
        });

        // Bukti AI bekerja (untuk penilaian dan debug).
        Schema::create('log_ai', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesan_id')->nullable()->constrained('pesan')->nullOnDelete();
            $table->string('layanan', 30);          // router, ai1, validator, ai2, ai3, ai4
            $table->json('input_json')->nullable();
            $table->json('output_json')->nullable();
            $table->unsignedInteger('latensi_ms')->nullable();
            $table->string('galat', 255)->nullable();
            $table->timestamps();

            $table->index('pesan_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_ai');
        Schema::dropIfExists('xp_log');
        Schema::dropIfExists('user_misi');
        Schema::dropIfExists('misi_harian');
        Schema::dropIfExists('user_lencana');
        Schema::dropIfExists('lencana');
    }
};
