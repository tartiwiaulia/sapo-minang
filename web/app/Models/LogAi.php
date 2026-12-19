<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * Bukti AI bekerja: input, output, latensi tiap layanan.
 */
#[Fillable([
    'pesan_id', 'layanan', 'input_json', 'output_json', 'latensi_ms', 'galat',
])]
class LogAi extends Model
{
    protected $table = 'log_ai';

    protected function casts(): array
    {
        return [
            'input_json' => 'array',
            'output_json' => 'array',
        ];
    }
}
