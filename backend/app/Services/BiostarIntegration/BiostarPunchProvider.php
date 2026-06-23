<?php

namespace App\Services\BiostarIntegration;

use App\Models\BiostarConfig;
use App\Models\HybridCourse;
use App\Services\Attendance\Punch;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class BiostarPunchProvider
{
    public function forCourse(HybridCourse $course, Collection $students): Collection
    {
        $config = BiostarConfig::query()
            ->where('ville_id', $course->ville_id)
            ->where('etablissement_id', $course->etablissement_id)
            ->first();

        if (!$config) {
            return collect();
        }

        $ids = $students->pluck('id')->all();
        $start = CarbonImmutable::parse($course->date->format('Y-m-d') . ' ' . $course->pointage_start_hour)->subMinutes(abs($config->offset_minutes));
        $end = CarbonImmutable::parse($course->date->format('Y-m-d') . ' ' . $course->heure_fin)->addMinutes(max(120, (int) $course->exit_capture_window));

        return DB::connection('biostar')
            ->table('punchlog')
            ->whereBetween('punch_time', [$start, $end])
            ->whereIn('etudiant_id', $ids)
            ->where('devnm', 'not like', 'TOUR%')
            ->where('devnm', 'not like', 'ACCES HCK%')
            ->orderBy('punch_time')
            ->get()
            ->map(fn ($row) => new Punch(
                etudiantId: (int) $row->etudiant_id,
                time: CarbonImmutable::parse($row->punch_time)->addMinutes((int) $config->offset_minutes),
                deviceId: (string) $row->devid,
                deviceName: (string) $row->devnm,
            ));
    }
}

