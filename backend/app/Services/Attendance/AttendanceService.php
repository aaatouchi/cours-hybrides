<?php

namespace App\Services\Attendance;

use App\Models\AttendanceState;
use App\Models\HybridCourse;
use App\Services\BiostarIntegration\BiostarPunchProvider;
use Illuminate\Support\Collection;

class AttendanceService
{
    public function __construct(
        private readonly HybridAttendanceEngine $engine,
        private readonly AudienceResolver $audienceResolver,
        private readonly BiostarPunchProvider $biostarPunchProvider,
    ) {
    }

    public function recalculate(HybridCourse $course): Collection
    {
        $course->load(['salles', 'groups']);
        $students = $this->audienceResolver->forCourse($course);
        $punches = $this->biostarPunchProvider->forCourse($course, $students);
        $results = $this->engine->compute($course, $students, $punches);

        $results->each(function (AttendanceResult $result) use ($course) {
            $state = AttendanceState::firstOrNew([
                'cours_hybride_id' => $course->id,
                'etudiant_id' => $result->etudiantId,
            ]);

            if ($state->is_manual_override) {
                return;
            }

            $state->fill([
                'status' => $result->status,
                'punch_in' => $result->punchIn,
                'punch_out' => $result->punchOut,
                'punch_time' => $result->punchTime,
                'device_name' => $result->deviceName,
                'source' => $result->source,
                'computed_at' => now(),
            ])->save();
        });

        return $course->attendanceStates()->with('etudiant')->get();
    }
}

