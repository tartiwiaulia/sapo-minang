<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Data kamus / aturan adat (tetap, di-seed dari Google Sheet tim).
 * Tiga tabel: sumber (S01–S76), hubungan (22), kartu_adat (50).
 */
return new class extends Migration
{
    public function up(): void
    {
        // S01–S76. Wajib untuk Pasal 14 (sumber & lisensi).
        Schema::create('sumber', function (Blueprint $table) {
            $table->string('id', 5)->primary();          // S01..S76
            $table->string('judul', 255);
            $table->string('penulis', 255)->nullable();
            $table->unsignedSmallInteger('tahun')->nullable();
            $table->string('tautan', 500)->nullable();
            $table->string('jenis', 40)->nullable();     // Jurnal, Tesis, Skripsi, Web, Dataset
            $table->string('lisensi', 255)->nullable();
            $table->string('dipakai_untuk', 255)->nullable();
            $table->string('nagari', 120)->nullable();
            $table->timestamps();
        });

        // 22 hubungan (gabungan tab AI 1 Silsilah + AI 2 Aturan).
        // Bentuk ini juga yang dipakai resources/js/data/hubungan.js.
        Schema::create('hubungan', function (Blueprint $table) {
            $table->string('kode', 40)->primary();       // ibu, saudara_lk_ibu, ...
            $table->string('id_tabel', 4)->unique();      // A01..A22
            $table->string('nama', 120);                  // Ibu, Saudara laki-laki ibu
            $table->string('pendek', 60)->nullable();     // ibu, sdr. lk ibu
            $table->string('jalur', 80);                  // "ibu > saudara_pr > suami"
            $table->json('sapaan');                       // ["Pak Etek", "Pak Tuo", "Sumando"]
            $table->string('sapaan_utama', 80);           // Pak Etek
            $table->string('sapaan_tua', 255)->nullable();   // untuk yang lebih tua
            $table->string('sapaan_muda', 255)->nullable();  // untuk yang lebih muda
            $table->string('sapaan_lain', 255)->nullable();  // variasi lain
            $table->enum('posisi_suku', ['sasuku', 'bako', 'suku_lain']);
            $table->tinyInteger('generasi');              // -2 .. +2
            $table->text('peran')->nullable();
            $table->string('nagari', 120)->nullable();
            $table->json('sumber_ids');                   // ["S01","S02"]
            $table->string('catatan', 255)->nullable();
            $table->enum('status', ['belum_dicek', 'sudah_dicek', 'perlu_revisi'])->default('belum_dicek');
            $table->timestamps();
        });

        // 50 kartu adat (AI 4, RAG).
        Schema::create('kartu_adat', function (Blueprint $table) {
            $table->string('id', 4)->primary();           // A01..A50
            $table->string('judul', 150);                 // Topik
            $table->text('sebutan_lain')->nullable();
            $table->text('isi');
            $table->string('kata_kunci', 255)->nullable();
            $table->json('sumber_ids');                   // ["S04","S11"]
            $table->string('nagari', 120)->nullable();
            $table->enum('status', ['belum_dicek', 'sudah_dicek', 'perlu_revisi'])->default('belum_dicek');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kartu_adat');
        Schema::dropIfExists('hubungan');
        Schema::dropIfExists('sumber');
    }
};
