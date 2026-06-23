<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttendanceStateHistory extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'attendance_state_id',
        'old_status',
        'new_status',
        'motif',
        'changed_by_user_id',
        'changed_at',
    ];

    protected $casts = [
        'changed_at' => 'datetime',
    ];
}

