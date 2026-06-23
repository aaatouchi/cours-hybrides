<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QrCodeSession extends Model
{
    protected $fillable = [
        'cours_hybride_id',
        'token',
        'expires_at',
        'created_by_user_id',
        'used_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'used_at' => 'datetime',
    ];

    public function scans(): HasMany
    {
        return $this->hasMany(QrCodeScan::class);
    }
}

