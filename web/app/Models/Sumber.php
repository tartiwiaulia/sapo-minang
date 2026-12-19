<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * S01–S76: sumber dan lisensi (wajib Pasal 14).
 */
#[Fillable([
    'id', 'judul', 'penulis', 'tahun', 'tautan', 'jenis',
    'lisensi', 'dipakai_untuk', 'nagari',
])]
class Sumber extends Model
{
    protected $table = 'sumber';

    protected $primaryKey = 'id';

    protected $keyType = 'string';

    public $incrementing = false;

    protected function casts(): array
    {
        return [
            'tahun' => 'integer',
        ];
    }
}
