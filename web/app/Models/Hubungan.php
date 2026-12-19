<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * 22 hubungan kekerabatan (gabungan AI 1 Silsilah + AI 2 Aturan).
 * Sumber data: Google Sheet tim, tab AI 1 & AI 2.
 */
#[Fillable([
    'kode', 'id_tabel', 'nama', 'pendek', 'jalur', 'sapaan', 'sapaan_utama',
    'sapaan_tua', 'sapaan_muda', 'sapaan_lain', 'posisi_suku', 'generasi',
    'peran', 'nagari', 'sumber_ids', 'catatan', 'status',
])]
class Hubungan extends Model
{
    protected $table = 'hubungan';

    protected $primaryKey = 'kode';

    protected $keyType = 'string';

    public $incrementing = false;

    protected function casts(): array
    {
        return [
            'sapaan' => 'array',
            'sumber_ids' => 'array',
            'generasi' => 'integer',
        ];
    }
}
