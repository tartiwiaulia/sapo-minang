<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * 50 kartu adat (AI 4, RAG).
 */
#[Fillable([
    'id', 'judul', 'sebutan_lain', 'isi', 'kata_kunci',
    'sumber_ids', 'nagari', 'status',
])]
class KartuAdat extends Model
{
    protected $table = 'kartu_adat';

    protected $primaryKey = 'id';

    protected $keyType = 'string';

    public $incrementing = false;

    protected function casts(): array
    {
        return [
            'sumber_ids' => 'array',
        ];
    }
}
