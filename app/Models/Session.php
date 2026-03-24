<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Ce modèle est conservé pour compatibilité mais les sessions live
 * sont gérées directement via le modèle Course (type = 'live').
 */
class Session extends Model
{
    protected $fillable = [
        'title',
        'subject_id',
        'scheduled_at',
        'duration',
        'meet_link',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
    ];
}
