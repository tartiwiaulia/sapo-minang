<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Anggota pohon yang sudah disimpan (maks 28 per pohon, satu per hubungan).
 */
#[Fillable([
    'pohon_id', 'kode_hubungan', 'jalur', 'nama_panggilan', 'sapaan',
    'garis', 'generasi', 'posisi_suku', 'dari_pesan_id',
])]
class AnggotaPohon extends Model
{
    protected $table = 'anggota_pohon';

    protected function casts(): array
    {
        return [
            'generasi' => 'integer',
        ];
    }

    public function pohon(): BelongsTo
    {
        return $this->belongsTo(Pohon::class);
    }

    public function hubungan(): BelongsTo
    {
        return $this->belongsTo(Hubungan::class, 'kode_hubungan', 'kode');
    }
}
