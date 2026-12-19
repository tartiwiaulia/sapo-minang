<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Riwayat chat: percakapan + pesan (kartu JSON apa adanya dari layanan AI).
 * Bentuk kartu mengikuti kontrak di PANGGIL-APO-LENGKAP.md bagian 6.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('percakapan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('judul', 120)->nullable();
            $table->timestamps();
        });

        Schema::create('pesan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('percakapan_id')->constrained('percakapan')->cascadeOnDelete();
            $table->enum('peran', ['user', 'ai']);
            $table->string('teks', 500)->nullable();
            $table->enum('jenis_kartu', ['jalur', 'nada', 'adat', 'tanya_balik', 'tolak'])->nullable();
            $table->json('kartu_json')->nullable();
            $table->string('jalur', 80)->nullable();
            $table->string('kode_hubungan', 40)->nullable();
            $table->boolean('tersimpan')->default(false);     // sudah masuk pohon
            $table->unsignedInteger('waktu_respon_ms')->nullable();
            $table->timestamps();

            $table->index('percakapan_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesan');
        Schema::dropIfExists('percakapan');
    }
};
