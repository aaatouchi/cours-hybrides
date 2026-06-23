<?php

namespace App\Console\Commands;

use App\Enums\AttendanceStatus;
use App\Models\HybridCourse;
use App\Models\SessionSnapshot;
use App\Services\Attendance\AttendanceService;
use Carbon\CarbonImmutable;
use Illuminate\Console\Command;

class SyncAttendanceSnapshots extends Command
{
    protected $signature = 'attendance:sync-snapshots {--from=} {--to=}';

    protected $description = 'Calcule et persiste les snapshots des cours termines.';

    public function handle(AttendanceService $attendanceService): int
    {
        $from = CarbonImmutable::parse($this->option('from') ?: yesterday()->toDateString())->startOfDay();
        $to = CarbonImmutable::parse($this->option('to') ?: yesterday()->toDateString())->endOfDay();

        HybridCourse::whereBetween('date', [$from->toDateString(), $to->toDateString()])
            ->chunkById(50, function ($courses) use ($attendanceService) {
                foreach ($courses as $course) {
                    $states = $attendanceService->recalculate($course);
                    foreach ($states as $state) {
                        $status = $state->status instanceof AttendanceStatus ? $state->status : AttendanceStatus::from($state->status);
                        SessionSnapshot::updateOrCreate(
                            ['etudiant_id' => $state->etudiant_id, 'cours_hybride_id' => $course->id, 'date_session' => $course->date],
                            ['status' => $status->value, 'is_absent' => $status->countsAsAbsent(), 'source' => $state->source, 'computed_at' => now()]
                        );
                    }
                }
            });

        $this->info('Snapshots synchronises.');

        return self::SUCCESS;
    }
}

