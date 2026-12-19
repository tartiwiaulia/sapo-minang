<?php

namespace App\Http\Controllers;

use App\Models\LogAi;
use App\Services\AiService;
use App\Services\NadaService;
use App\Services\TanyaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

/**
 * API untuk frontend (tanya.js):
 *   POST /api/tanya  {teks, pohon[]}        -> kartu jalur / tanya_balik / adat / tolak
 *   POST /api/nada   {teks, penerima}       -> kartu nada (meter kato nan ampek)
 *   POST /api/suara  {teks|kode, tokoh}     -> audio/wav suara Etek (disimpan di storage supaya cepat)
 *   GET  /api/kesehatan                     -> status layanan AI (Mode Demo)
 */
class AiController extends Controller
{
    public function __construct(
        private TanyaService $tanya,
        private NadaService $nada,
        private AiService $ai,
    ) {
    }

    public function tanya(Request $request): JsonResponse
    {
        $data = $request->validate([
            'teks' => ['required', 'string', 'max:500'],
            'pohon' => ['array'],
            'pohon.*' => ['string', 'max:40'],
        ]);

        $mulai = microtime(true);

        try {
            $hasil = $this->tanya->tanya($data['teks'], $data['pohon'] ?? []);
            $layanan = ($hasil['meta']['mode'] ?? '') === 'ai4' ? 'ai4' : 'ai1';
            $this->catatLog($layanan, $data, $hasil, $hasil['meta']['waktu_ms'] ?? null);

            return response()->json($hasil);
        } catch (\Throwable $e) {
            report($e);
            $latensi = (int) round((microtime(true) - $mulai) * 1000);
            $this->catatLog('router', $data, null, $latensi, $e->getMessage());

            return response()->json([
                'jenis_kartu' => 'tolak',
                'kartu' => [
                    'depan' => ['ringkas' => 'Maaf, layanan AI sedang tidak bisa dihubungi. Coba lagi sebentar, ya.'],
                    'belakang' => [],
                ],
                'chip' => [],
                'boleh_simpan' => false,
                'galat' => true,
            ], 200);
        }
    }

    public function nada(Request $request): JsonResponse
    {
        $data = $request->validate([
            'teks' => ['required', 'string', 'max:600'],
            'penerima' => ['required', 'string', 'max:40'],
        ]);

        $mulai = microtime(true);

        try {
            $hasil = $this->nada->nilai($data['teks'], $data['penerima']);
            $this->catatLog('ai3', $data, $hasil, $hasil['meta']['waktu_ms'] ?? null);

            return response()->json($hasil);
        } catch (\Throwable $e) {
            report($e);
            $latensi = (int) round((microtime(true) - $mulai) * 1000);
            $this->catatLog('ai3', $data, null, $latensi, $e->getMessage());

            return response()->json([
                'jenis_kartu' => 'tolak',
                'kartu' => [
                    'depan' => ['ringkas' => 'Maaf, layanan nada sedang tidak bisa dihubungi. Coba lagi sebentar, ya.'],
                    'belakang' => [],
                ],
                'chip' => [],
                'boleh_simpan' => false,
                'galat' => true,
            ], 200);
        }
    }

    public function suara(Request $request): Response
    {
        $data = $request->validate([
            'teks' => ['nullable', 'string', 'max:300', 'required_without:kode'],
            'kode' => ['nullable', 'string', 'regex:/^[AB]\d{2}$/', 'required_without:teks'],
            'tokoh' => ['nullable', 'string', 'regex:/^[a-z]{2,16}$/'],
            'jeda' => ['nullable', 'boolean'],
        ]);

        $teks = isset($data['teks']) ? Str::squish($data['teks']) : null;
        $kode = $data['kode'] ?? null;
        $tokoh = $data['tokoh'] ?? 'etek';
        $jeda = (bool) ($data['jeda'] ?? true);
        $berkas = 'suara/'.md5(json_encode([$teks, $kode, $tokoh, $jeda])).'.wav';
        $mulai = microtime(true);

        try {
            if (! Storage::disk('local')->exists($berkas)) {
                Storage::disk('local')->put($berkas, $this->ai->suara($teks, $kode, $tokoh, $jeda));
                $this->catatLog('suara', $data, ['berkas' => $berkas], (int) round((microtime(true) - $mulai) * 1000));
            }

            return response(Storage::disk('local')->get($berkas), 200, [
                'Content-Type' => 'audio/wav',
                'Cache-Control' => 'public, max-age=86400',
            ]);
        } catch (\Throwable $e) {
            report($e);
            $this->catatLog('suara', $data, null, (int) round((microtime(true) - $mulai) * 1000), $e->getMessage());

            // 503: frontend lalu memakai suara bawaan browser.
            return response()->json(['galat' => 'Suara Etek sedang tidak tersedia'], 503);
        }
    }

    public function kesehatan(): JsonResponse
    {
        return response()->json($this->ai->kesehatan());
    }

    private function catatLog(string $layanan, array $input, ?array $output, ?int $latensiMs, ?string $galat = null): void
    {
        try {
            LogAi::create([
                'layanan' => $layanan,
                'input_json' => $input,
                'output_json' => $output,
                'latensi_ms' => $latensiMs,
                'galat' => $galat !== null ? Str::limit($galat, 255, '') : null,
            ]);
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
