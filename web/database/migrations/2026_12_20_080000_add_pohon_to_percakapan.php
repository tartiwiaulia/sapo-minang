<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Pohon keluarga per obrolan: tiap obrolan Batanyo menyimpan daftar kode hubungan yang disimpan di obrolan itu.
 * null = obrolan lama (sebelum fitur ini); pohonnya diturunkan dari kartu yang tersimpan.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('percakapan', function (Blueprint $table) {
            $table->json('pohon')->nullable()->after('judul');
        });
    }

    public function down(): void
    {
        Schema::table('percakapan', function (Blueprint $table) {
            $table->dropColumn('pohon');
        });
    }
};
