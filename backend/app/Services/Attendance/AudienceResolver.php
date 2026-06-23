<?php

namespace App\Services\Attendance;

use App\Models\Etudiant;
use App\Models\HybridCourse;
use Illuminate\Support\Collection;

class AudienceResolver
{
    public function forCourse(HybridCourse $course): Collection
    {
        $studentMatricules = $course->students()->pluck('matricule');
        if ($studentMatricules->isNotEmpty()) {
            return Etudiant::query()
                ->whereIn('matricule', $studentMatricules)
                ->orderBy('last_name')
                ->orderBy('first_name')
                ->get();
        }

        $query = Etudiant::query()->where('promotion_id', $course->promotion_id);

        if ($course->ville_id) {
            $query->where('ville_id', $course->ville_id);
        }

        $groupIds = $course->groups()->pluck('groups.id');
        if ($groupIds->isNotEmpty()) {
            $query->whereIn('group_id', $groupIds);
        }

        return $query->orderBy('last_name')->orderBy('first_name')->get();
    }
}
