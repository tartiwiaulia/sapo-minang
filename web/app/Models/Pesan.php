<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Pesan dan kartu. kartu_json disimpan apa adanya dari layanan AI.
 */
#[Fillable([
    'percakapan_id', 'peran', 'teks', 'jenis_kartu', 'kartu_json',
    'jalur', 'kode_hubungan', 'tersimpan', 'waktu_respon_ms',
])]
class Pesan extends Model
{
    protected $table = 'pesan';

    protected function casts(): array
    {
        return [
            'kartu_json' => 'array',
            'tersimpan' => 'boolean',
        ];
    }

    public function percakapan(): BelongsTo
    {
        return $this->belongsTo(Percakapan::class);
    }
}
