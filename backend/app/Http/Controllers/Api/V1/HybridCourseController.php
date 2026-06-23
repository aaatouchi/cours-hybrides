<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreHybridCourseRequest;
use App\Models\HybridCourse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HybridCourseController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $courses = HybridCourse::query()
            ->with(['salles', 'groups'])
            ->when($request->filled('date'), fn ($query) => $query->whereDate('date', $request->date('date')))
            ->when($request->filled('promotion_id'), fn ($query) => $query->where('promotion_id', $request->integer('promotion_id')))
            ->when($request->filled('enseignant_id'), fn ($query) => $query->where('enseignant_id', $request->integer('enseignant_id')))
            ->when($request->filled('attendance_mode'), fn ($query) => $query->where('attendance_mode', $request->string('attendance_mode')))
            ->when($request->filled('tracking_method'), fn ($query) => $query->where('tracking_method', $request->string('tracking_method')))
            ->latest('date')
            ->paginate($request->integer('per_page', 20));

        return response()->json($courses);
    }

    public function store(StoreHybridCourseRequest $request): JsonResponse
    {
        $course = HybridCourse::create($request->safe()->except(['salles_ids', 'group_ids']));
        $course->salles()->sync($request->input('salles_ids'));
        $course->groups()->sync($request->input('group_ids', []));

        return response()->json($course->load(['salles', 'groups']), 201);
    }

    public function show(HybridCourse $hybridCourse): JsonResponse
    {
        return response()->json($hybridCourse->load(['salles', 'groups', 'attendanceStates']));
    }

    public function update(StoreHybridCourseRequest $request, HybridCourse $hybridCourse): JsonResponse
    {
        abort_if($hybridCourse->archived_at !== null, 422, 'Impossible de modifier un cours archive sans le desarchiver.');

        $hybridCourse->update($request->safe()->except(['salles_ids', 'group_ids']));
        $hybridCourse->salles()->sync($request->input('salles_ids'));
        $hybridCourse->groups()->sync($request->input('group_ids', []));

        return response()->json($hybridCourse->load(['salles', 'groups']));
    }

    public function destroy(HybridCourse $hybridCourse): JsonResponse
    {
        $hybridCourse->delete();

        return response()->json(status: 204);
    }

    public function archive(HybridCourse $hybridCourse): JsonResponse
    {
        $hybridCourse->forceFill(['archived_at' => now()])->save();

        return response()->json($hybridCourse);
    }

    public function unarchive(HybridCourse $hybridCourse): JsonResponse
    {
        $hybridCourse->forceFill(['archived_at' => null])->save();

        return response()->json($hybridCourse);
    }

    public function importEdt(Request $request): JsonResponse
    {
        $request->validate(['file' => ['required', 'file', 'mimes:xlsx,csv']]);

        return response()->json([
            'message' => 'Import EDT recu. Brancher ici un import Maatwebsite Excel avec preview et correction inline.',
        ], 202);
    }
}

