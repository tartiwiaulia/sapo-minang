<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Pohon keluarga: satu pohon per user, anggota tersimpan.
 * UI: maks 15 orang, 3 generasi, hanya berubah setelah user menekan "Simpan".
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pohon', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('nama', 100)->default('Pohon keluargaku');
            $table->timestamps();
        });

        Schema::create('anggota_pohon', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pohon_id')->constrained('pohon')->cascadeOnDelete();
            $table->string('kode_hubungan', 40);       // -> hubungan.kode
            $table->string('jalur', 80);
            $table->string('nama_panggilan', 60)->nullable();
            $table->string('sapaan', 80);
            $table->enum('garis', ['ibu', 'ayah', 'pasangan']);
            $table->tinyInteger('generasi');
            $table->enum('posisi_suku', ['sasuku', 'bako', 'suku_lain']);
            $table->foreignId('dari_pesan_id')->nullable();  // pesan yang disimpan
            $table->timestamps();

            // satu hubungan sekali di pohon (MVP)
            $table->unique(['pohon_id', 'kode_hubungan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('anggota_pohon');
        Schema::dropIfExists('pohon');
    }
};
