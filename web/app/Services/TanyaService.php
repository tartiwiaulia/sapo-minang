<?php

namespace App\Services;

use App\Models\Hubungan;
use App\Models\KartuAdat;

/**
 * Merakit kartu jawaban untuk POST /api/tanya.
 *
 * Urutan:
 *   1. Pertanyaan bertipe "apa itu ...? / kenapa ...?" (bukan "aku panggil apa") -> AI 4 (kartu adat, RAG).
 *      Kalau tidak ada kartu yang cocok, jawab jujur "belum ada sumbernya" (tidak menebak).
 *   2. Selain itu -> AI 1 (IndoBERT): kode hubungan -> kartu jalur (data AI 2 di tabel hubungan).
 *   3. Hasil AI 1 tanya_balik / di_luar_topik / di_luar_daftar -> kartu tanya_balik / tolak.
 *
 * Bentuk keluaran mengikuti kontrak di PANGGIL-APO-LENGKAP.md (Bagian B, nomor 6)
 * dan sama dengan mock resources/js/mock/ai.js, supaya frontend tidak perlu diubah.
 */
class TanyaService
{
    private const POSISI = [
        'sasuku' => 'Satu suku',
        'bako' => 'Bako',
        'suku_lain' => 'Suku lain',
    ];

    private const ALASAN = [
        'sasuku' => 'Dia satu suku denganmu, karena garis keturunan Minangkabau mengikuti ibu.',
        'bako' => 'Dia keluarga pihak ayahmu (bako). Sukunya mengikuti suku ayahmu, bukan sukumu.',
        'suku_lain' => 'Dia masuk ke keluarga lewat pernikahan atau garis lain, jadi sukunya berbeda denganmu.',
    ];

    private const PERTAMA = [
        'ibu' => 'Ibumu',
        'ayah' => 'Ayahmu',
        'saudara_lk' => 'Saudara laki-lakimu',
        'saudara_pr' => 'Saudara perempuanmu',
    ];

    private const LANJUT = [
        'ibu' => 'ibunya',
        'ayah' => 'ayahnya',
        'saudara_lk' => 'saudara laki-lakinya',
        'saudara_pr' => 'saudara perempuannya',
        'anak' => 'anaknya',
        'suami' => 'suaminya',
        'istri' => 'istrinya',
    ];

    private const CHIP_CONTOH = ['Suami etek aku panggil apa?', 'Apa itu bako?', 'Uwo itu siapa?', 'Peran mamak apa?'];

    public function __construct(private AiService $ai)
    {
    }

    /**
     * @param  array<int, string>  $pohon  kode hubungan yang sudah ada di pohon user
     */
    public function tanya(string $teks, array $pohon = []): array
    {
        $mulai = microtime(true);

        // 1) AI 4: pertanyaan adat ("apa itu bako?", "peran mamak apa?")
        $ai4 = $this->ai->ai4Cari($teks);
        if (($ai4['niat_adat'] ?? false) === true) {
            $hasil = ($ai4['kartu'] ?? null) ? $this->kartuAdat($ai4['kartu']) : $this->kartuAdatKosong();
            $hasil['meta'] = ['waktu_ms' => (int) round((microtime(true) - $mulai) * 1000), 'mode' => 'ai4', 'skor' => $ai4['skor'] ?? null];

            return $hasil;
        }

        // 2) AI 1: kalimat -> kode hubungan
        $ai1 = $this->ai->ai1Tanya($teks);

        $hasil = match ($ai1['hasil'] ?? '') {
            'ok' => $this->dariLabel($ai1['label'], $pohon),
            'tanya_balik' => $this->kartuTanyaBalik($ai1['pilihan'] ?? []),
            'di_luar_topik' => $this->kartuTolak('Aku cuma bisa bantu soal sapaan, nada bicara, dan adat keluarga Minang. Coba salah satu ini:'),
            'di_luar_daftar' => $this->kartuTolak('Hubungan itu belum ada di daftar kami (baru 22 hubungan). Kami sedang menambahkannya.'),
            default => $this->kartuTolak('Maaf, aku belum bisa membaca pertanyaan itu. Coba tulis dengan kalimat lain, ya.'),
        };

        $hasil['meta'] = [
            'waktu_ms' => (int) round((microtime(true) - $mulai) * 1000),
            'mode' => 'ai',
            'yakin' => $ai1['yakin'] ?? null,
        ];

        return $hasil;
    }

    /** Kartu jalur dari kode hubungan (data AI 2 di tabel hubungan). */
    public function kartuJalur(string $kode, array $pohon = []): ?array
    {
        $h = Hubungan::find($kode);
        if (! $h) {
            return null;
        }

        $langkah = array_values(array_filter(array_map('trim', explode('>', (string) $h->jalur))));
        $sudahAda = in_array($kode, $pohon, true);
        $penuh = count($pohon) >= 15;

        return [
            'jenis_kartu' => 'jalur',
            'kode_hubungan' => $kode,
            'jalur' => $langkah,
            'kartu' => [
                'depan' => [
                    'sapaan' => $h->sapaan_utama,
                    'ringkas' => $h->nama,
                    'variasi' => array_values(array_slice($h->sapaan ?? [], 1)),
                ],
                'belakang' => [
                    'langkah' => array_map(fn ($s, $i) => $i === 0 ? (self::PERTAMA[$s] ?? $s) : (self::LANJUT[$s] ?? $s), $langkah, array_keys($langkah)),
                    'posisi_suku' => $h->posisi_suku,
                    'posisi_nama' => self::POSISI[$h->posisi_suku] ?? $h->posisi_suku,
                    'peran' => $h->peran,
                    'alasan' => self::ALASAN[$h->posisi_suku] ?? '',
                    'catatan' => $h->catatan,
                    'sumber' => $h->sumber_ids ?? [],
                    'perlu_revisi' => $h->status === 'perlu_revisi',
                ],
            ],
            'chip' => [],
            'boleh_simpan' => ! $sudahAda && ! $penuh,
            'alasan_tidak_simpan' => $sudahAda ? 'sudah_ada' : ($penuh ? 'pohon_penuh' : null),
        ];
    }

    private function dariLabel(string $label, array $pohon): array
    {
        $kartu = $this->kartuJalur($label, $pohon);
        if ($kartu) {
            return $kartu;
        }

        // AI 1 bisa mengeluarkan label yang belum ada di tabel hubungan (mis. 28 hubungan baru).
        // Untuk sekarang: tanya balik ke daftar nama, supaya user memilih.
        return $this->kartuTanyaBalik([$label]);
    }

    /** Kartu adat dari AI 4 (isi kartu di tabel kartu_adat). */
    private function kartuAdat(array $kartu): array
    {
        $k = KartuAdat::find($kartu['id'] ?? '');
        $judul = $k?->judul ?? ($kartu['judul'] ?? '');
        $isi = $k?->isi ?? ($kartu['isi'] ?? '');
        $paragraf = array_values(array_filter(array_map('trim', preg_split('/\n+/', (string) $isi))));
        $sumber = $k?->sumber_ids ?? ($kartu['sumber'] ?? []);

        return [
            'jenis_kartu' => 'adat',
            'ditemukan' => true,
            'kartu' => [
                'depan' => ['judul' => $judul, 'ringkas' => $paragraf[0] ?? $isi],
                'belakang' => [
                    'paragraf' => array_slice($paragraf, 1),
                    'sumber' => $sumber,
                    'perlu_revisi' => ($k?->status ?? ($kartu['status'] ?? '')) === 'perlu_revisi',
                ],
            ],
            'boleh_simpan' => false,
        ];
    }

    private function kartuAdatKosong(): array
    {
        return [
            'jenis_kartu' => 'adat',
            'ditemukan' => false,
            'kartu' => [
                'depan' => [
                    'judul' => 'Belum ada sumbernya',
                    'ringkas' => 'Topik ini belum ada di 50 kartu adat kami. Lebih baik jujur daripada menebak.',
                ],
                'belakang' => null,
            ],
            'boleh_simpan' => false,
        ];
    }

    private function kartuTanyaBalik(array $pilihan): array
    {
        $nama = Hubungan::whereIn('kode', $pilihan)->pluck('nama', 'kode')->all();
        $chip = [];
        foreach ($pilihan as $kode) {
            $chip[] = $nama[$kode] ?? $kode;
        }

        return [
            'jenis_kartu' => 'tanya_balik',
            'jalur' => [],
            'kartu' => [
                'depan' => ['pertanyaan' => 'Maksudmu yang mana? Pilih salah satu.'],
                'belakang' => [],
            ],
            'chip' => array_slice($chip, 0, 4),
            'boleh_simpan' => false,
        ];
    }

    private function kartuTolak(string $ringkas): array
    {
        return [
            'jenis_kartu' => 'tolak',
            'kartu' => ['depan' => ['ringkas' => $ringkas], 'belakang' => []],
            'chip' => self::CHIP_CONTOH,
            'boleh_simpan' => false,
        ];
    }
}
