<?php

namespace App\Models;

use App\Enums\AttendanceStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttendanceState extends Model
{
    protected $fillable = [
        'cours_hybride_id',
        'etudiant_id',
        'status',
        'punch_in',
        'punch_out',
        'punch_time',
        'device_name',
        'source',
        'is_manual_override',
        'computed_at',
    ];

    protected $casts = [
        'status' => AttendanceStatus::class,
        'punch_in' => 'datetime',
        'punch_out' => 'datetime',
        'punch_time' => 'datetime',
        'is_manual_override' => 'boolean',
        'computed_at' => 'datetime',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(HybridCourse::class, 'cours_hybride_id');
    }

    public function etudiant(): BelongsTo
    {
        return $this->belongsTo(Etudiant::class);
    }
}

