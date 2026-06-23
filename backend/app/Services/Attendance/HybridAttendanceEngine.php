<?php

namespace App\Services\Attendance;

use App\Enums\AttendanceMode;
use App\Enums\AttendanceStatus;
use App\Models\Etudiant;
use App\Models\HybridCourse;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

class HybridAttendanceEngine
{
    /**
     * @param Collection<int, Etudiant> $students
     * @param Collection<int, Punch> $punches
     * @return Collection<int, AttendanceResult>
     */
    public function compute(HybridCourse $course, Collection $students, Collection $punches): Collection
    {
        $allowedDeviceIds = $this->allowedDeviceIds($course);
        $filteredPunches = $allowedDeviceIds === null
            ? $punches
            : $punches->filter(fn (Punch $punch) => $punch->deviceId !== null && in_array($punch->deviceId, $allowedDeviceIds, true));

        return $students->map(function (Etudiant $student) use ($course, $filteredPunches) {
            $studentPunches = $filteredPunches
                ->where('etudiantId', $student->id)
                ->sortBy(fn (Punch $punch) => $punch->time->timestamp)
                ->values();

            return $course->attendance_mode === AttendanceMode::Bicheck
                ? $this->computeBicheck($course, $student->id, $studentPunches)
                : $this->computeNormal($course, $student->id, $studentPunches);
        });
    }

    /**
     * @param Collection<int, Punch> $punches
     */
    private function computeNormal(HybridCourse $course, int $studentId, Collection $punches): AttendanceResult
    {
        [$entryStart, $entryEnd] = $this->entryWindow($course);
        $firstValidPunch = $punches->first(fn (Punch $punch) => $punch->time->betweenIncluded($entryStart, $entryEnd));

        if (!$firstValidPunch) {
            return new AttendanceResult($studentId, AttendanceStatus::Absent);
        }

        $courseStart = $this->atCourseDate($course, $course->heure_debut);
        $status = $firstValidPunch->time->lessThanOrEqualTo($courseStart)
            ? AttendanceStatus::Present
            : AttendanceStatus::Late;

        return new AttendanceResult(
            etudiantId: $studentId,
            status: $status,
            punchIn: $firstValidPunch->time,
            punchTime: $firstValidPunch->time,
            deviceName: $firstValidPunch->deviceName,
            source: $firstValidPunch->source,
        );
    }

    /**
     * @param Collection<int, Punch> $punches
     */
    private function computeBicheck(HybridCourse $course, int $studentId, Collection $punches): AttendanceResult
    {
        [$entryStart, $entryEnd] = $this->entryWindow($course);
        [$exitStart, $exitEnd] = $this->exitWindow($course);

        $punchIn = $punches->first(fn (Punch $punch) => $punch->time->betweenIncluded($entryStart, $entryEnd));
        $punchOut = $punches->reverse()->first(fn (Punch $punch) => $punch->time->betweenIncluded($exitStart, $exitEnd));

        if ($punchIn && $punchOut) {
            $courseStart = $this->atCourseDate($course, $course->heure_debut);
            $status = $punchIn->time->lessThanOrEqualTo($courseStart)
                ? AttendanceStatus::Present
                : AttendanceStatus::Late;

            return new AttendanceResult(
                etudiantId: $studentId,
                status: $status,
                punchIn: $punchIn->time,
                punchOut: $punchOut->time,
                punchTime: $punchIn->time,
                deviceName: $punchIn->deviceName,
                source: $punchIn->source,
            );
        }

        if ($punchIn && !$punchOut) {
            return new AttendanceResult($studentId, AttendanceStatus::PendingExit, punchIn: $punchIn->time, punchTime: $punchIn->time, deviceName: $punchIn->deviceName, source: $punchIn->source);
        }

        if ($punches->isNotEmpty()) {
            return new AttendanceResult($studentId, AttendanceStatus::PendingEntry);
        }

        return new AttendanceResult($studentId, AttendanceStatus::Absent);
    }

    private function entryWindow(HybridCourse $course): array
    {
        $start = $this->atCourseDate($course, $course->pointage_start_hour);
        $end = $this->atCourseDate($course, $course->heure_debut)->addMinutes((int) $course->tolerance);

        return [$start, $end];
    }

    private function exitWindow(HybridCourse $course): array
    {
        $start = $this->atCourseDate($course, $course->heure_fin)->subMinutes(30);
        $end = $this->atCourseDate($course, $course->heure_fin)->addMinutes((int) $course->exit_capture_window);

        return [$start, $end];
    }

    private function atCourseDate(HybridCourse $course, string $time): CarbonImmutable
    {
        return CarbonImmutable::parse($course->date->format('Y-m-d') . ' ' . $time);
    }

    private function allowedDeviceIds(HybridCourse $course): ?array
    {
        if (!$course->relationLoaded('salles')) {
            $course->load('salles');
        }

        if ($course->salles->isEmpty()) {
            return null;
        }

        return $course->salles
            ->flatMap(fn ($salle) => collect($salle->devices ?? [])->pluck('devid'))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }
}

