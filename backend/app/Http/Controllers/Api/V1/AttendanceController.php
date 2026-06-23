<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\AttendanceState;
use App\Models\AttendanceStateHistory;
use App\Models\Etudiant;
use App\Models\HybridCourse;
use App\Services\Attendance\AudienceResolver;
use App\Services\Attendance\AttendanceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(HybridCourse $hybridCourse, AudienceResolver $audienceResolver): JsonResponse
    {
        $states = $hybridCourse->attendanceStates()->with('etudiant')->get()->keyBy('etudiant_id');
        $audience = $audienceResolver->forCourse($hybridCourse);
        $data = $audience->map(function (Etudiant $etudiant) use ($states) {
            $state = $states->get($etudiant->id);

            if ($state) {
                return $state;
            }

            return [
                'id' => null,
                'etudiant_id' => $etudiant->id,
                'status' => 'absent',
                'punch_in' => null,
                'punch_out' => null,
                'punch_time' => null,
                'device_name' => null,
                'source' => 'expected',
                'etudiant' => $etudiant,
            ];
        })->values();

        $kpi = $data->countBy(fn ($state) => is_array($state) ? $state['status'] : $state->status->value);

        return response()->json([
            'data' => $data,
            'kpi' => [
                'total_attendus' => $data->count(),
                'presents' => (int) ($kpi['present'] ?? 0),
                'retards' => (int) ($kpi['late'] ?? 0),
                'absents' => (int) ($kpi['absent'] ?? 0),
                'pending_entry' => (int) ($kpi['pending_entry'] ?? 0),
                'pending_exit' => (int) ($kpi['pending_exit'] ?? 0),
            ],
        ]);
    }

    public function refresh(HybridCourse $hybridCourse, AttendanceService $attendanceService): JsonResponse
    {
        return response()->json(['data' => $attendanceService->recalculate($hybridCourse)]);
    }

    public function recalculate(HybridCourse $hybridCourse, AttendanceService $attendanceService): JsonResponse
    {
        return $this->refresh($hybridCourse, $attendanceService);
    }

    public function override(Request $request, HybridCourse $hybridCourse, Etudiant $etudiant): JsonResponse
    {
        $payload = $request->validate([
            'status' => ['required', 'in:present,late,absent,left_early'],
            'motif' => ['required', 'string', 'min:5'],
        ]);

        $state = AttendanceState::firstOrCreate(
            ['cours_hybride_id' => $hybridCourse->id, 'etudiant_id' => $etudiant->id],
            ['status' => 'absent', 'source' => 'manual']
        );

        AttendanceStateHistory::create([
            'attendance_state_id' => $state->id,
            'old_status' => $state->status?->value,
            'new_status' => $payload['status'],
            'motif' => $payload['motif'],
            'changed_by_user_id' => $request->user()?->id ?? 0,
            'changed_at' => now(),
        ]);

        $state->update([
            'status' => $payload['status'],
            'source' => 'manual',
            'is_manual_override' => true,
            'computed_at' => now(),
        ]);

        return response()->json($state->fresh());
    }
}
