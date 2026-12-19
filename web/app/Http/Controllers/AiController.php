<?php

namespace App\Http\Controllers;

use App\Models\LogAi;
use App\Services\AiService;
use App\Services\NadaService;
use App\Services\TanyaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * API untuk frontend (tanya.js):
 *   POST /api/tanya  {teks, pohon[]}        -> kartu jalur / tanya_balik / adat / tolak
 *   POST /api/nada   {teks, penerima}       -> kartu nada (meter kato nan ampek)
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
