<?php

namespace App\Models;

use App\Enums\AttendanceMode;
use App\Enums\TrackingMethod;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class HybridCourse extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'name',
        'date',
        'pointage_start_hour',
        'heure_debut',
        'heure_fin',
        'tolerance',
        'attendance_mode',
        'exit_capture_window',
        'tracking_method',
        'annee_universitaire',
        'etablissement_id',
        'promotion_id',
        'type_cours_id',
        'ville_id',
        'option_id',
        'enseignant_id',
        'enseignant_name',
        'archived_at',
    ];

    protected $casts = [
        'date' => 'date',
        'attendance_mode' => AttendanceMode::class,
        'tracking_method' => TrackingMethod::class,
        'archived_at' => 'datetime',
    ];

    public function salles(): BelongsToMany
    {
        return $this->belongsToMany(Salle::class, 'cours_hybride_salle');
    }

    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(Group::class, 'cours_hybride_group');
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(Student::class, 'hybrid_course_student')->withTimestamps();
    }

    public function attendanceStates(): HasMany
    {
        return $this->hasMany(AttendanceState::class, 'cours_hybride_id');
    }

    public function promotion(): BelongsTo
    {
        return $this->belongsTo(Promotion::class);
    }
}
