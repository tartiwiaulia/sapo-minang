<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * Misi harian (3 per hari, dipilih tetap per tanggal).
 */
#[Fillable(['tanggal', 'jenis', 'judul', 'target', 'xp', 'tingkat'])]
class MisiHarian extends Model
{
    protected $table = 'misi_harian';

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }
}
