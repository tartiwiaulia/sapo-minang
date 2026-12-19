<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * Lencana yang bisa didapat user.
 */
#[Fillable(['kode', 'nama', 'deskripsi', 'syarat_json', 'ikon'])]
class Lencana extends Model
{
    protected $table = 'lencana';

    protected function casts(): array
    {
        return [
            'syarat_json' => 'array',
        ];
    }
}
