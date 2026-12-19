<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * View sapaan_lemah: sapaan yang sering salah di Main, dipakai sebagai saran di Tanya.
 * (Penghubung Main -> Tanya, lihat PANGGIL-APO-LENGKAP.md bagian 7.)
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement('DROP VIEW IF EXISTS sapaan_lemah');
        DB::statement(<<<'SQL'
            CREATE VIEW sapaan_lemah AS
            SELECT s.user_id, j.kode_hubungan, COUNT(*) AS jumlah_salah
            FROM game_jawaban j
            JOIN game_sesi s ON s.id = j.game_sesi_id
            WHERE j.benar = 0 AND j.kode_hubungan IS NOT NULL
            GROUP BY s.user_id, j.kode_hubungan
        SQL);
    }

    public function down(): void
    {
        DB::statement('DROP VIEW IF EXISTS sapaan_lemah');
    }
};
