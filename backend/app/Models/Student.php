<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Student extends Model
{
    protected $fillable = ['nom', 'prenom', 'email', 'matricule'];

    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(HybridCourse::class, 'hybrid_course_student')->withTimestamps();
    }

    public function etudiant(): HasOne
    {
        return $this->hasOne(Etudiant::class, 'matricule', 'matricule');
    }

    public function syncEtudiant(int $promotionId = 1, ?int $villeId = 1, ?int $groupId = 1): Etudiant
    {
        return Etudiant::updateOrCreate(
            ['matricule' => $this->matricule],
            [
                'first_name' => $this->prenom,
                'last_name' => $this->nom,
                'promotion_id' => $promotionId,
                'ville_id' => $villeId,
                'group_id' => $groupId,
            ]
        );
    }
}
