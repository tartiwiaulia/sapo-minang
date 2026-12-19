<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Satu pohon per user.
 */
#[Fillable(['user_id', 'nama'])]
class Pohon extends Model
{
    protected $table = 'pohon';

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function anggota(): HasMany
    {
        return $this->hasMany(AnggotaPohon::class);
    }
}
