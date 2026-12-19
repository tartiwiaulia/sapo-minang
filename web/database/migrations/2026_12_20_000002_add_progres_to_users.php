<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Kolom tambahan di tabel users untuk progres akun.
 * Mengikuti bentuk state di resources/js/akun.js (sebelumnya disimpan di localStorage).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedInteger('xp')->default(0)->after('password');
            $table->unsignedSmallInteger('level')->default(1)->after('xp');
            $table->unsignedSmallInteger('streak')->default(0)->after('level');
            $table->unsignedSmallInteger('streak_terpanjang')->default(0)->after('streak');
            $table->date('terakhir_main')->nullable()->after('streak_terpanjang');
            $table->string('avatar', 30)->default('etek')->after('terakhir_main');

            // statistik kumulatif (dari akun.js: statistik.*)
            $table->unsignedInteger('tebak_benar')->default(0);
            $table->unsignedInteger('tebak_total')->default(0);
            $table->unsignedInteger('sopan_benar')->default(0);
            $table->unsignedInteger('sopan_total')->default(0);
            $table->unsignedSmallInteger('kombo_terbaik')->default(0);
            $table->unsignedSmallInteger('peti_dibuka')->default(0);
            $table->unsignedInteger('xp_total')->default(0);

            // hitungan aktivitas untuk lencana/misi
            $table->unsignedInteger('hitung_tanya')->default(0);
            $table->unsignedInteger('hitung_kamus')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'xp', 'level', 'streak', 'streak_terpanjang', 'terakhir_main', 'avatar',
                'tebak_benar', 'tebak_total', 'sopan_benar', 'sopan_total', 'kombo_terbaik',
                'peti_dibuka', 'xp_total', 'hitung_tanya', 'hitung_kamus',
            ]);
        });
    }
};
