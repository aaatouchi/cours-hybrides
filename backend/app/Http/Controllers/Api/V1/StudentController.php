<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\HybridCourse;
use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $students = Student::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $search = '%' . trim((string) $request->string('q')) . '%';
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('nom', 'like', $search)
                        ->orWhere('prenom', 'like', $search)
                        ->orWhere('email', 'like', $search)
                        ->orWhere('matricule', 'like', $search);
                });
            })
            ->orderBy('nom')
            ->orderBy('prenom')
            ->paginate($request->integer('per_page', 50));

        return response()->json($students);
    }

    public function store(Request $request): JsonResponse
    {
        $student = Student::create($this->validated($request));
        $student->syncEtudiant();

        return response()->json($student, 201);
    }

    public function show(Student $student): JsonResponse
    {
        return response()->json($student);
    }

    public function update(Request $request, Student $student): JsonResponse
    {
        $student->update($this->validated($request, $student));
        $student->syncEtudiant();

        return response()->json($student);
    }

    public function destroy(Student $student): JsonResponse
    {
        $student->delete();

        return response()->json(status: 204);
    }

    public function forCourse(HybridCourse $hybridCourse): JsonResponse
    {
        return response()->json([
            'data' => $hybridCourse->students()->orderBy('nom')->orderBy('prenom')->get(),
        ]);
    }

    public function syncCourse(Request $request, HybridCourse $hybridCourse): JsonResponse
    {
        $payload = $request->validate([
            'student_ids' => ['required', 'array'],
            'student_ids.*' => ['integer', 'exists:students,id'],
        ]);

        $hybridCourse->students()->sync($payload['student_ids']);
        Student::whereIn('id', $payload['student_ids'])->get()->each(function (Student $student) use ($hybridCourse) {
            $student->syncEtudiant(
                promotionId: (int) $hybridCourse->promotion_id,
                villeId: $hybridCourse->ville_id,
                groupId: $hybridCourse->groups()->value('groups.id')
            );
        });

        return response()->json([
            'data' => $hybridCourse->students()->orderBy('nom')->orderBy('prenom')->get(),
        ]);
    }

    private function validated(Request $request, ?Student $student = null): array
    {
        $id = $student?->id ?? 'NULL';

        return $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'prenom' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:students,email,' . $id],
            'matricule' => ['required', 'string', 'max:50', 'unique:students,matricule,' . $id],
        ]);
    }
}
