<?php

namespace App\Services;

use App\Models\Hubungan;

/**
 * Merakit kartu nada (meter kato nan ampek) untuk POST /api/nada dari AI 3.
 *
 * AI 3 (NusaBERT + TF-IDF) menerima posisi penerima ('lebih tua' | 'lebih muda' | 'sebaya' | 'disegani')
 * dan mengembalikan gaya, peluang, cocok, komentar, temuan, saran.
 * Bentuk kartu disamakan dengan mock resources/js/mock/ai.js (fungsi nilaiNada).
 */
class NadaService
{
    /** Posisi penerima -> gaya yang seharusnya (usulan; sama dengan mock). */
    private const POSISI_KE_GAYA = [
        'lebih tua' => 'mandaki',
        'lebih muda' => 'manurun',
        'sebaya' => 'mandata',
        'disegani' => 'malereang',
    ];

    /** Gaya yang seharusnya untuk tiap kode hubungan (usulan; sama dengan mock SEHARUSNYA + 6 hubungan baru). */
    private const SEHARUSNYA = [
        'ibu' => 'mandaki', 'ayah' => 'mandaki', 'saudara_lk_ibu' => 'mandaki', 'saudara_pr_ibu' => 'mandaki',
        'saudara_pr_ayah' => 'mandaki', 'saudara_lk_ayah' => 'mandaki', 'nenek_ibu' => 'mandaki', 'kakek_ibu' => 'mandaki',
        'nenek_ayah' => 'mandaki', 'kakek_ayah' => 'mandaki',
        'suami_saudara_pr_ibu' => 'malereang', 'suami_saudara_pr_ayah' => 'malereang', 'istri_saudara_lk_ibu' => 'malereang',
        'istri_saudara_lk_ayah' => 'malereang', 'suami_saudara_pr' => 'malereang', 'istri_saudara_lk' => 'malereang',
        'mertua_lk' => 'malereang', 'mertua_pr' => 'malereang',
        'saudara_lk' => 'mandata', 'saudara_pr' => 'mandata', 'anak_saudara_lk_ibu' => 'mandata', 'anak_saudara_pr_ibu' => 'mandata',
        'anak_saudara_pr_ayah' => 'mandata', 'anak_saudara_lk_ayah' => 'mandata', 'teman' => 'mandata',
        'anak_saudara_pr' => 'manurun', 'anak_saudara_lk' => 'manurun', 'menantu' => 'manurun', 'cucu' => 'manurun',
    ];

    private const BUKAN_SAPAAN = ['sebut nama', 'sebut gelar', '[?]'];

    private const SARAN = [
        'mandaki' => 'Untuk :sapaan, pakai gaya mandaki: sebut ":sapaan" sebagai pengganti "kamu", pakai "ambo", dan sampaikan sambil minta izin atau memohon.',
        'manurun' => 'Untuk :sapaan, pakai gaya manurun: lembut dan membimbing, boleh pakai "nak" atau "diak", dan sertakan alasannya.',
        'mandata' => 'Untuk :sapaan, gaya mandata (santai dan akrab) sudah wajar.',
        'malereang' => 'Untuk :sapaan, pakai gaya malereang: sampaikan maksud dengan halus atau tidak langsung, pakai "ambo" dan kata seperti "barangkali" atau "kok buliah".',
    ];

    public function __construct(private AiService $ai)
    {
    }

    /**
     * @param  string  $penerimaKode  kode hubungan (dari pohon) atau 'teman'
     */
    public function nilai(string $teks, string $penerimaKode): array
    {
        $mulai = microtime(true);

        $seharusnya = self::SEHARUSNYA[$penerimaKode] ?? 'mandaki';
        $posisi = array_search($seharusnya, self::POSISI_KE_GAYA, true) ?: 'lebih tua';
        $sapaanDb = $penerimaKode === 'teman' ? 'temanmu' : Hubungan::find($penerimaKode)?->sapaan_utama;
        $sapaan = (! $sapaanDb || in_array(mb_strtolower($sapaanDb), self::BUKAN_SAPAAN, true))
            ? ($seharusnya === 'manurun' ? 'Nak' : 'dia')
            : $sapaanDb;

        $ai = $this->ai->ai3Nilai($teks, $posisi, $sapaan);
        $gaya = $ai['gaya'] ?? 'mandata';
        $cocok = ($ai['cocok'] ?? false) && ($ai['gaya_pas'] ?? $seharusnya) === $seharusnya;

        $peluang = $ai['peluang'] ?? [];
        $skor = [];
        foreach (['mandaki', 'manurun', 'mandata', 'malereang'] as $l) {
            $skor[$l] = round((float) ($peluang[$l] ?? 0), 2);
        }

        // temuan dari penulis_ulang: [{jenis, kata, alasan}]
        $temuan = array_values($ai['temuan'] ?? []);
        $potong = array_map(fn ($t) => ($t['jenis'] ?? '') === 'kasar' ? 30 : (($t['jenis'] ?? '') === 'panggil' ? 25 : 12), $temuan);
        $skorSopan = max(0, 100 - array_sum($potong));
        $tingkat = $skorSopan >= 80 ? 'sopan' : ($skorSopan >= 50 ? 'kurang' : 'tidak');

        $kataDiganti = [];
        foreach ($temuan as $t) {
            if (! empty($t['kata'])) {
                $ke = match ($t['jenis'] ?? '') {
                    'diri' => 'ambo',
                    'kamu' => $sapaan,
                    default => '',
                };
                $kataDiganti[] = ['dari' => $t['kata'], 'ke' => $ke];
            }
        }

        $saran = $cocok
            ? ($tingkat === 'sopan' ? "Nadanya sudah pas untuk {$sapaan}." : "Gayanya sudah pas untuk {$sapaan}, tapi susunan katanya masih perlu dirapikan.")
            : str_replace(':sapaan', $sapaan, self::SARAN[$seharusnya]);
        return [
            'jenis_kartu' => 'nada',
            'penerima_kode' => $penerimaKode,
            'penerima_sapaan' => $sapaan,
            'label' => $gaya,
            'skor' => $skor,
            'label_seharusnya' => $seharusnya,
            'cocok' => $cocok,
            'yakin' => max($skor ?: [0]) >= 0.4,
            'saran' => $saran,
            'kata_diganti' => $kataDiganti,
            'komentar' => $ai['komentar'] ?? [],
            'kesopanan' => [
                'skor' => $skorSopan,
                'tingkat' => $tingkat,
                'temuan' => array_map(fn ($t, $i) => [
                    'kata' => $t['kata'] ?? null,
                    'alasan' => $t['alasan'] ?? '',
                    'kurang' => $potong[$i] ?? 0,
                ], $temuan, array_keys($temuan)),
                'perbaikan' => $cocok && $tingkat === 'sopan' ? null : ($ai['saran'] ?? null),
            ],
            'teks' => $teks,
            'meta' => [
                'waktu_ms' => (int) round((microtime(true) - $mulai) * 1000),
                'mode' => 'ai',
                'posisi' => $posisi,
            ],
        ];
    }
}
