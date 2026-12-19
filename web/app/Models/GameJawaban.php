<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Jawaban per soal di game.
 */
#[Fillable([
    'game_sesi_id', 'soal_json', 'jawaban_user', 'jawaban_benar',
    'benar', 'kode_hubungan', 'label_nada', 'waktu_ms',
])]
class GameJawaban extends Model
{
    protected $table = 'game_jawaban';

    protected function casts(): array
    {
        return [
            'soal_json' => 'array',
            'benar' => 'boolean',
        ];
    }

    public function sesi(): BelongsTo
    {
        return $this->belongsTo(GameSesi::class, 'game_sesi_id');
    }
}
