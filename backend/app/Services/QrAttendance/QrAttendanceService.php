<?php

namespace App\Services\QrAttendance;

use App\Enums\TrackingMethod;
use App\Models\AttendanceState;
use App\Models\Etudiant;
use App\Models\HybridCourse;
use App\Models\QrCodeScan;
use App\Models\QrCodeSession;
use App\Models\Student;
use App\Services\Attendance\AudienceResolver;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use RuntimeException;

class QrAttendanceService
{
    public function __construct(private readonly AudienceResolver $audienceResolver)
    {
    }

    public function generate(HybridCourse $course, int $userId): QrCodeSession
    {
        if ($course->tracking_method !== TrackingMethod::QrCode) {
            throw new RuntimeException('La generation QR est disponible uniquement pour les cours en mode qr_code.');
        }

        return QrCodeSession::create([
            'cours_hybride_id' => $course->id,
            'token' => Str::random(64),
            'expires_at' => now()->addMinutes(5),
            'created_by_user_id' => $userId,
        ]);
    }

    public function scan(Request $request): AttendanceState
    {
        $request->validate([
            'token' => ['required', 'string', 'size:64'],
            'etudiant_id' => ['nullable', 'integer', 'exists:etudiants,id'],
            'student_id' => ['nullable', 'integer', 'exists:students,id'],
        ]);

        if (! $request->filled('etudiant_id') && ! $request->filled('student_id')) {
            throw new RuntimeException('Selectionnez un etudiant avant de scanner le QR.');
        }

        $session = QrCodeSession::where('token', $request->string('token'))->first();
        if (! $session) {
            throw new RuntimeException('Token QR invalide. Generez d abord un QR depuis la page presence du cours.');
        }
        $course = HybridCourse::findOrFail($session->cours_hybride_id);
        $etudiantId = $this->resolveEtudiantId($request, $course);
        $accepted = false;
        $failure = null;

        try {
            if ($session->expires_at->isPast()) {
                throw new RuntimeException('QR expire.');
            }

            if (!$this->audienceResolver->forCourse($course)->contains('id', $etudiantId)) {
                throw new RuntimeException('Etudiant hors audience du cours.');
            }

            if (QrCodeScan::where('cours_hybride_id', $course->id)->where('etudiant_id', $etudiantId)->where('accepted', true)->exists()) {
                throw new RuntimeException('Double scan refuse.');
            }

            $accepted = true;
            return AttendanceState::updateOrCreate(
                ['cours_hybride_id' => $course->id, 'etudiant_id' => $etudiantId],
                ['status' => 'present', 'punch_time' => now(), 'source' => 'qr_code', 'computed_at' => now()]
            );
        } catch (RuntimeException $exception) {
            $failure = $exception->getMessage();
            throw $exception;
        } finally {
            QrCodeScan::create([
                'qr_code_session_id' => $session->id,
                'cours_hybride_id' => $course->id,
                'etudiant_id' => $etudiantId,
                'ip_address' => $request->ip(),
                'user_agent' => substr((string) $request->userAgent(), 0, 500),
                'scanned_at' => now(),
                'accepted' => $accepted,
                'failure_reason' => $failure,
            ]);
        }
    }

    private function resolveEtudiantId(Request $request, HybridCourse $course): int
    {
        if ($request->filled('etudiant_id')) {
            return (int) $request->integer('etudiant_id');
        }

        $student = Student::findOrFail($request->integer('student_id'));
        $student->syncEtudiant(
            promotionId: (int) $course->promotion_id,
            villeId: $course->ville_id,
            groupId: $course->groups()->value('groups.id')
        );

        return (int) Etudiant::where('matricule', $student->matricule)->value('id');
    }
}
