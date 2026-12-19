<?php

namespace App\Http\Controllers;

use App\Services\AiService;
use App\Services\NadaService;
use App\Services\TanyaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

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

        try {
            return response()->json($this->tanya->tanya($data['teks'], $data['pohon'] ?? []));
        } catch (\Throwable $e) {
            report($e);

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

        try {
            return response()->json($this->nada->nilai($data['teks'], $data['penerima']));
        } catch (\Throwable $e) {
            report($e);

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
}
