<?php

namespace Database\Seeders;

use App\Models\Lencana;
use App\Models\MisiHarian;
use App\Models\Pohon;
use App\Models\AnggotaPohon;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Lencana, misi harian, dan akun demo (dengan pohon contoh).
 * Sumber aturan: resources/js/akun.js (LENCANA, KUMPULAN_MISI).
 */
class GamifikasiSeeder extends Seeder
{
    public function run(): void
    {
        $lencana = [
            ['kode' => 'pohon_pertama', 'nama' => 'Pohon Pertama', 'deskripsi' => 'Simpan 1 orang ke pohon', 'syarat_json' => ['jenis' => 'pohon', 'target' => 1], 'ikon' => 'pohon'],
            ['kode' => 'keluarga_lengkap', 'nama' => 'Keluarga Lengkap', 'deskripsi' => 'Isi pohon sampai 10 orang', 'syarat_json' => ['jenis' => 'pohon', 'target' => 10], 'ikon' => 'rumah'],
            ['kode' => 'rajin_bertanya', 'nama' => 'Rajin Bertanya', 'deskripsi' => 'Tanya 10 kali', 'syarat_json' => ['jenis' => 'tanya', 'target' => 10], 'ikon' => 'chat'],
            ['kode' => 'mamak_sejati', 'nama' => 'Mamak Sejati', 'deskripsi' => 'Dapat 3 bintang di Tebak Sapaan', 'syarat_json' => ['jenis' => 'bintang', 'target' => 1], 'ikon' => 'bintang'],
            ['kode' => 'telinga_halus', 'nama' => 'Telinga Halus', 'deskripsi' => '20 jawaban benar di Sopan atau Tidak?', 'syarat_json' => ['jenis' => 'sopan', 'target' => 20], 'ikon' => 'telinga'],
            ['kode' => 'kombo_api', 'nama' => 'Kombo Api', 'deskripsi' => 'Benar 8 kali beruntun', 'syarat_json' => ['jenis' => 'kombo', 'target' => 8], 'ikon' => 'api'],
            ['kode' => 'seminggu_beruntun', 'nama' => 'Seminggu Beruntun', 'deskripsi' => 'Main 7 hari berturut-turut', 'syarat_json' => ['jenis' => 'streak', 'target' => 7], 'ikon' => 'kalender'],
            ['kode' => 'peti_pertama', 'nama' => 'Peti Songket', 'deskripsi' => 'Selesaikan semua misi harian', 'syarat_json' => ['jenis' => 'peti', 'target' => 1], 'ikon' => 'peti'],
            ['kode' => 'pencari_sumber', 'nama' => 'Pencari Sumber', 'deskripsi' => 'Buka halaman Sumber', 'syarat_json' => ['jenis' => 'sumber', 'target' => 1], 'ikon' => 'buku'],
        ];
        foreach ($lencana as $l) {
            Lencana::updateOrCreate(['kode' => $l['kode']], $l);
        }

        // misi hari ini (contoh: 3 misi untuk tanggal hari ini)
        $misi = [
            ['jenis' => 'tanya', 'judul' => 'Tanya 2 hal soal keluarga', 'target' => 2, 'xp' => 15],
            ['jenis' => 'simpan', 'judul' => 'Simpan 1 orang ke pohon', 'target' => 1, 'xp' => 15],
            ['jenis' => 'benar', 'judul' => 'Jawab benar 4 soal di Main', 'target' => 4, 'xp' => 20],
        ];
        foreach ($misi as $m) {
            MisiHarian::updateOrCreate(
                ['tanggal' => now()->toDateString(), 'jenis' => $m['jenis']],
                $m + ['tanggal' => now()->toDateString()],
            );
        }

        // akun demo dengan pohon 5 anggota
        $demo = User::updateOrCreate(
            ['email' => 'demo@sapominang.id'],
            [
                'name' => 'Demo SapoMinang',
                'password' => Hash::make('demo12345'),
                'xp' => 20,
                'level' => 1,
                'streak' => 1,
                'xp_total' => 20,
            ],
        );

        $pohon = Pohon::firstOrCreate(['user_id' => $demo->id], ['nama' => 'Pohon keluargaku']);

        $contoh = ['ibu', 'ayah', 'saudara_lk_ibu', 'saudara_pr_ibu', 'nenek_ibu'];
        foreach ($contoh as $kode) {
            $h = \App\Models\Hubungan::find($kode);
            if (! $h) {
                continue;
            }
            AnggotaPohon::firstOrCreate(
                ['pohon_id' => $pohon->id, 'kode_hubungan' => $kode],
                [
                    'jalur' => $h->jalur,
                    'sapaan' => $h->sapaan_utama,
                    'garis' => str_starts_with($kode, 'ayah') ? 'ayah' : 'ibu',
                    'generasi' => $h->generasi,
                    'posisi_suku' => $h->posisi_suku,
                ],
            );
        }

        $this->command?->info('Gamifikasi: lencana, misi harian, akun demo siap');
    }
}
