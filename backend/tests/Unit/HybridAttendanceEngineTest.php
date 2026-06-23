<?php

namespace Tests\Unit;

use App\Enums\AttendanceMode;
use App\Enums\AttendanceStatus;
use App\Models\Etudiant;
use App\Models\HybridCourse;
use App\Services\Attendance\HybridAttendanceEngine;
use App\Services\Attendance\Punch;
use Carbon\CarbonImmutable;
use PHPUnit\Framework\TestCase;

class HybridAttendanceEngineTest extends TestCase
{
    public function test_it_marks_normal_attendance_as_present_late_or_absent(): void
    {
        $course = new HybridCourse([
            'date' => '2026-06-20',
            'pointage_start_hour' => '08:00',
            'heure_debut' => '08:30',
            'heure_fin' => '10:30',
            'tolerance' => 15,
            'attendance_mode' => AttendanceMode::Normal,
        ]);

        $students = collect([
            $this->student(1),
            $this->student(2),
            $this->student(3),
        ]);

        $punches = collect([
            new Punch(1, CarbonImmutable::parse('2026-06-20 08:20')),
            new Punch(2, CarbonImmutable::parse('2026-06-20 08:40')),
        ]);

        $results = (new HybridAttendanceEngine())->compute($course, $students, $punches);

        $this->assertSame(AttendanceStatus::Present, $results[0]->status);
        $this->assertSame(AttendanceStatus::Late, $results[1]->status);
        $this->assertSame(AttendanceStatus::Absent, $results[2]->status);
    }

    public function test_it_marks_bicheck_missing_exit_as_pending_exit(): void
    {
        $course = new HybridCourse([
            'date' => '2026-06-20',
            'pointage_start_hour' => '08:00',
            'heure_debut' => '08:30',
            'heure_fin' => '10:30',
            'tolerance' => 15,
            'exit_capture_window' => 30,
            'attendance_mode' => AttendanceMode::Bicheck,
        ]);

        $results = (new HybridAttendanceEngine())->compute($course, collect([$this->student(1)]), collect([
            new Punch(1, CarbonImmutable::parse('2026-06-20 08:20')),
        ]));

        $this->assertSame(AttendanceStatus::PendingExit, $results[0]->status);
    }

    private function student(int $id): Etudiant
    {
        $student = new Etudiant();
        $student->id = $id;

        return $student;
    }
}

