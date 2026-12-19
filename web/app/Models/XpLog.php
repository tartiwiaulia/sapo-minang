<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * Jejak XP.
 */
#[Fillable(['user_id', 'sumber', 'jumlah'])]
class XpLog extends Model
{
    protected $table = 'xp_log';
}
