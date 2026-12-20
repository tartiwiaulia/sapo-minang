<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Satu percakapan di tab Tanya.
 */
#[Fillable(['user_id', 'judul', 'pohon'])]
class Percakapan extends Model
{
    protected $table = 'percakapan';

    protected function casts(): array
    {
        return ['pohon' => 'array'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function pesan(): HasMany
    {
        return $this->hasMany(Pesan::class);
    }
}
