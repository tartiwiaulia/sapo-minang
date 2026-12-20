<?php

namespace App\Http\Controllers;

use App\Models\Percakapan;
use App\Models\Pesan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Riwayat chat Batanyo milik user yang login (daftar obrolan seperti ChatGPT).
 *
 *   GET    /api/riwayat                      -> [{id, judul, diubah, pohon}]   daftar obrolan (terbaru dulu, maks 50)
 *   GET    /api/riwayat/{id}                 -> {id, pesan: [...], pohon}       isi satu obrolan
 *   PUT    /api/riwayat {id?, pesan, pohon?} -> {id}                            simpan; tanpa id = obrolan baru
 *
 * pohon = kode hubungan yang disimpan di obrolan itu (pohon keluarga per obrolan, maks 28).
 *   DELETE /api/riwayat/{id}          -> hapus satu obrolan
 *
 * Tamu menyimpan riwayat di localStorage (tanya.js).
 */
class RiwayatController extends Controller
{
    private const MAKS_PESAN = 40;

    private const MAKS_DAFTAR = 50;

    private const MAKS_POHON = 28;

    private const JENIS = ['jalur', 'nada', 'adat', 'tanya_balik', 'tolak'];

    public function index(Request $request): JsonResponse
    {
        $daftar = Percakapan::where('user_id', $request->user()->id)
            ->whereHas('pesan')
            ->orderByDesc('updated_at')->orderByDesc('id')
            ->limit(self::MAKS_DAFTAR)
            ->get(['id', 'judul', 'pohon', 'updated_at'])
            ->map(fn (Percakapan $p) => ['id' => $p->id, 'judul' => $p->judul ?: 'Obrolan', 'diubah' => $p->updated_at?->toIso8601String(), 'pohon' => $p->pohon]);

        return response()->json($daftar);
    }

    public function show(Request $request, int $id): JsonResponse
    {
        $p = $this->milik($request, $id);

        $pesan = $p->pesan()->orderBy('id')->get()
            ->map(fn (Pesan $m) => $m->kartu_json ?? ['peran' => $m->peran, 'teks' => $m->teks])
            ->values();

        return response()->json(['id' => $p->id, 'pesan' => $pesan, 'pohon' => $p->pohon]);
    }

    public function simpan(Request $request): JsonResponse
    {
        $request->validate([
            'id' => ['nullable', 'integer'],
            'pesan' => ['present', 'array', 'max:'.self::MAKS_PESAN],
            'pesan.*' => ['array'],
            'pesan.*.peran' => ['required', 'in:user,ai'],
            'pesan.*.teks' => ['nullable', 'string', 'max:2000'],
            'pohon' => ['sometimes', 'nullable', 'array', 'max:'.self::MAKS_POHON],
            'pohon.*' => ['string', 'max:40', 'regex:/^[a-z_]+$/'],
        ]);
        // validate() hanya mengembalikan kunci yang disebut di aturan; isi kartu dipakai utuh setelah lolos cek
        $pesan = array_values((array) $request->input('pesan', []));

        // batasi ukuran supaya satu permintaan tidak membebani database
        if (strlen((string) json_encode($pesan)) > 400_000) {
            return response()->json(['ok' => false, 'alasan' => 'terlalu_besar'], 422);
        }

        $p = DB::transaction(function () use ($request, $pesan) {
            $id = $request->input('id');
            $p = $id ? $this->milik($request, (int) $id) : Percakapan::create(['user_id' => $request->user()->id]);
            $p->pesan()->delete();

            foreach ($pesan as $m) {
                $jenis = $m['jenis_kartu'] ?? null;
                $p->pesan()->create([
                    'peran' => $m['peran'],
                    'teks' => isset($m['teks']) ? Str::limit((string) $m['teks'], 495, '') : null,
                    'jenis_kartu' => in_array($jenis, self::JENIS, true) ? $jenis : null,
                    'kartu_json' => $m,
                    'jalur' => isset($m['jalur']) && is_string($m['jalur']) ? Str::limit($m['jalur'], 80, '') : null,
                    'kode_hubungan' => isset($m['kode_hubungan']) && is_string($m['kode_hubungan']) ? Str::limit($m['kode_hubungan'], 40, '') : null,
                    'tersimpan' => (bool) ($m['tersimpan'] ?? false),
                ]);
            }

            $pertama = collect($pesan)->firstWhere('peran', 'user');
            $p->judul = $pertama ? Str::limit((string) ($pertama['teks'] ?? ''), 115) : null;
            if ($request->has('pohon')) {
                $p->pohon = array_values(array_unique((array) $request->input('pohon', [])));
            }
            $p->save();
            $p->touch();

            return $p;
        });

        return response()->json(['ok' => true, 'id' => $p->id]);
    }

    public function hapus(Request $request, int $id): JsonResponse
    {
        $this->milik($request, $id)->delete();

        return response()->json(['ok' => true]);
    }

    /** Obrolan milik user yang login; milik orang lain dianggap tidak ada (404). */
    private function milik(Request $request, int $id): Percakapan
    {
        return Percakapan::where('user_id', $request->user()->id)->findOrFail($id);
    }
}
