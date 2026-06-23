<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\AttendanceState;
use App\Models\HybridCourse;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function __invoke(): JsonResponse
    {
        return response()->json([
            'cours_du_jour' => HybridCourse::whereDate('date', today())->count(),
            'presences_du_jour' => AttendanceState::whereDate('created_at', today())->count(),
            'alertes_techniques' => [],
        ]);
    }
}

