<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

/**
 * Klien HTTP ke layanan AI (FastAPI, folder ai-service).
 *
 * Endpoint:
 *   POST /ai1/tanya  {kalimat}                     -> AI 1 (IndoBERT)
 *   POST /ai3/nilai  {kalimat, posisi, sapaan}     -> AI 3 (NusaBERT + TF-IDF)
 *   POST /suara      {teks|kode, tokoh, jeda}      -> audio/wav suara Etek
 *   GET  /kesehatan                                -> status layanan
 */
class AiService
{
    private string $url;

    private int $timeout;

    public function __construct()
    {
        $this->url = rtrim((string) config('services.ai_service.url'), '/');
        $this->timeout = (int) config('services.ai_service.timeout', 15);
    }

    /** AI 1: kalimat -> kode hubungan / tanya_balik / di_luar_topik / di_luar_daftar. */
    public function ai1Tanya(string $kalimat): array
    {
        return $this->kirim('/ai1/tanya', ['kalimat' => $kalimat]);
    }

    /** AI 3: kalimat + posisi penerima -> gaya, cocok, komentar, saran. */
    public function ai3Nilai(string $kalimat, string $posisi, ?string $sapaan = null): array
    {
        return $this->kirim('/ai3/nilai', [
            'kalimat' => $kalimat,
            'posisi' => $posisi,
            'sapaan' => $sapaan,
        ]);
    }

    /** AI 4: pertanyaan adat -> kartu adat yang paling cocok (RAG tanpa LLM). */
    public function ai4Cari(string $kalimat): array
    {
        return $this->kirim('/ai4/cari', ['kalimat' => $kalimat]);
    }

    /** Suara Etek: teks Minang (atau kode rekaman naskah) -> isi file WAV. */
    public function suara(?string $teks, ?string $kode, string $tokoh = 'etek', bool $jeda = true): string
    {
        $r = Http::timeout(max($this->timeout, 60))->post($this->url.'/suara', array_filter([
            'teks' => $teks,
            'kode' => $kode,
            'tokoh' => $tokoh,
            'jeda' => $jeda,
        ], fn ($v) => $v !== null));

        if (! $r->ok()) {
            throw new \RuntimeException('AI service /suara gagal: HTTP '.$r->status().' '.$r->body());
        }

        return $r->body();
    }

    /** Status layanan (untuk halaman Mode Demo). */
    public function kesehatan(): array
    {
        try {
            $r = Http::timeout(3)->get($this->url.'/kesehatan');
            if (! $r->ok()) {
                return ['ok' => false, 'galat' => 'HTTP '.$r->status()];
            }

            $json = $r->json();

            return is_array($json)
                ? ($json + ['ok' => false])
                : ['ok' => false, 'galat' => 'Respon layanan AI tidak valid'];
        } catch (\Throwable $e) {
            return ['ok' => false, 'galat' => $e->getMessage()];
        }
    }

    private function kirim(string $path, array $data): array
    {
        $r = Http::timeout($this->timeout)->acceptJson()->post($this->url.$path, $data);

        if (! $r->ok()) {
            throw new \RuntimeException('AI service '.$path.' gagal: HTTP '.$r->status().' '.$r->body());
        }

        return $r->json();
    }
}
