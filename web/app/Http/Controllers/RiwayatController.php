<?php

namespace App\Http\Controllers;

use App\Models\Percakapan;
use App\Models\Pesan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Riwayat chat Batanyo milik user yang login (versi sederhana: satu obrolan aktif).
 *
 *   GET    /api/riwayat           -> [pesan...] obrolan terakhir (objek pesan apa adanya dari frontend)
 *   PUT    /api/riwayat {pesan}   -> simpan ulang isi obrolan terakhir (maks 40 pesan terakhir)
 *   DELETE /api/riwayat           -> mulai obrolan baru (obrolan lama tetap tersimpan di database)
 *
 * Tamu menyimpan riwayat di localStorage (tanya.js).
 */
class RiwayatController extends Controller
{
    private const MAKS = 40;

    private const JENIS = ['jalur', 'nada', 'adat', 'tanya_balik', 'tolak'];

    public function index(Request $request): JsonResponse
    {
        $p = $this->aktif($request);
        if (! $p) {
            return response()->json([]);
        }

        $pesan = $p->pesan()->orderBy('id')->get()
            ->map(fn (Pesan $m) => $m->kartu_json ?? ['peran' => $m->peran, 'teks' => $m->teks])
            ->values();

        return response()->json($pesan);
    }

    public function simpan(Request $request): JsonResponse
    {
        $data = $request->validate([
            'pesan' => ['present', 'array', 'max:'.self::MAKS],
            'pesan.*' => ['array'],
            'pesan.*.peran' => ['required', 'in:user,ai'],
            'pesan.*.teks' => ['nullable', 'string', 'max:2000'],
        ]);
        // validate() hanya mengembalikan kunci yang disebut di aturan; isi kartu dipakai utuh setelah lolos cek
        $data['pesan'] = array_values((array) $request->input('pesan', []));

        // batasi ukuran supaya satu permintaan tidak membebani database
        if (strlen((string) json_encode($data['pesan'])) > 400_000) {
            return response()->json(['ok' => false, 'alasan' => 'terlalu_besar'], 422);
        }

        DB::transaction(function () use ($request, $data) {
            $p = $this->aktif($request) ?? Percakapan::create(['user_id' => $request->user()->id]);
            $p->pesan()->delete();

            foreach ($data['pesan'] as $m) {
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

            $pertama = collect($data['pesan'])->firstWhere('peran', 'user');
            $p->update(['judul' => $pertama ? Str::limit((string) ($pertama['teks'] ?? ''), 115) : null]);
            $p->touch();
        });

        return response()->json(['ok' => true]);
    }

    public function hapus(Request $request): JsonResponse
    {
        $p = $this->aktif($request);
        // obrolan lama tidak dihapus; cukup buka obrolan baru yang kosong
        if ($p && $p->pesan()->exists()) {
            Percakapan::create(['user_id' => $request->user()->id]);
        }

        return response()->json(['ok' => true]);
    }

    private function aktif(Request $request): ?Percakapan
    {
        return Percakapan::where('user_id', $request->user()->id)->latest('id')->first();
    }
}
