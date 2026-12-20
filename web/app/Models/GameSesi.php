<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Satu sesi game (Tebak Sapaan atau Sopan atau Tidak?).
 */
#[Fillable([
    'user_id', 'jenis', 'tingkat', 'skor', 'benar', 'jumlah_soal',
    'nyawa_sisa', 'kombo_terbaik', 'bintang', 'xp_didapat', 'mulai', 'selesai',
])]
class GameSesi extends Model
{
    protected $table = 'game_sesi';

    protected function casts(): array
    {
        return [
            'mulai' => 'datetime',
            'selesai' => 'datetime',
            'bintang' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function jawaban(): HasMany
    {
        return $this->hasMany(GameJawaban::class);
    }
}
