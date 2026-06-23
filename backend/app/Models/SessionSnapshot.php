<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SessionSnapshot extends Model
{
    protected $fillable = [
        'etudiant_id',
        'cours_hybride_id',
        'date_session',
        'status',
        'is_absent',
        'source',
        'computed_at',
    ];

    protected $casts = [
        'date_session' => 'date',
        'is_absent' => 'boolean',
        'computed_at' => 'datetime',
    ];
}

