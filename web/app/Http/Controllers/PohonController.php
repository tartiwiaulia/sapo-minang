<?php

namespace App\Http\Controllers;

use App\Models\AnggotaPohon;
use App\Models\Hubungan;
use App\Models\Pohon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Pohon keluarga milik user yang login (disimpan di tabel pohon + anggota_pohon).
 *
 *   GET    /api/pohon         -> ["ibu", "saudara_pr_ibu", ...]   (kode hubungan, urut disimpan)
 *   POST   /api/pohon {kode}  -> simpan satu anggota (detail dari tabel hubungan)
 *   DELETE /api/pohon/{kode}  -> hapus satu anggota
 *
 * Tamu (belum login) tetap memakai localStorage di akun.js — tidak ada baris user,
 * jadi endpoint ini hanya dipakai kalau request membawa sesi login.
 */
class PohonController extends Controller
{
    private const MAKS = 28;

    public function index(Request $request): JsonResponse
    {
        $pohon = $this->pohonUser($request);

        return response()->json($pohon?->anggota()->orderBy('id')->pluck('kode_hubungan')->all() ?? []);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'kode' => ['required', 'string', 'max:40', 'exists:hubungan,kode'],
        ]);

        $pohon = $this->pohonUser($request, true);

        if ($pohon->anggota()->count() >= self::MAKS) {
            return response()->json(['ok' => false, 'alasan' => 'pohon_penuh'], 422);
        }

        $h = Hubungan::find($data['kode']);

        $anggota = AnggotaPohon::firstOrCreate(
            ['pohon_id' => $pohon->id, 'kode_hubungan' => $data['kode']],
            [
                'jalur' => $h->jalur,
                'nama_panggilan' => null,
                'sapaan' => $h->sapaan_utama,
                'garis' => str_starts_with((string) $h->jalur, 'ayah') ? 'ayah' : (str_contains((string) $h->jalur, 'suami') || str_contains((string) $h->jalur, 'istri') ? 'pasangan' : 'ibu'),
                'generasi' => $h->generasi,
                'posisi_suku' => $h->posisi_suku,
            ],
        );

        return response()->json(['ok' => true, 'baru' => $anggota->wasRecentlyCreated]);
    }

    public function destroy(Request $request, string $kode): JsonResponse
    {
        $pohon = $this->pohonUser($request);
        $pohon?->anggota()->where('kode_hubungan', $kode)->delete();

        return response()->json(['ok' => true]);
    }

    private function pohonUser(Request $request, bool $buat = false): ?Pohon
    {
        $user = $request->user();
        if (! $user) {
            return null;
        }

        return $buat ? Pohon::firstOrCreate(['user_id' => $user->id]) : Pohon::where('user_id', $user->id)->first();
    }
}
