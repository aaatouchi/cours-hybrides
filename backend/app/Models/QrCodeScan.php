<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QrCodeScan extends Model
{
    protected $fillable = [
        'qr_code_session_id',
        'cours_hybride_id',
        'etudiant_id',
        'ip_address',
        'user_agent',
        'scanned_at',
        'accepted',
        'failure_reason',
    ];

    protected $casts = [
        'scanned_at' => 'datetime',
        'accepted' => 'boolean',
    ];
}

