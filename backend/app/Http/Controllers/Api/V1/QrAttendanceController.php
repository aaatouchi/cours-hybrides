<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\HybridCourse;
use App\Services\QrAttendance\QrAttendanceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrAttendanceController extends Controller
{
    public function generate(HybridCourse $hybridCourse, Request $request, QrAttendanceService $service): JsonResponse
    {
        try {
            $session = $service->generate($hybridCourse, $request->user()?->id ?? 0);
        } catch (RuntimeException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], 422);
        }

        $payload = '/api/v1/qr/scan?token=' . $session->token;

        return response()->json([
            'token' => $session->token,
            'expires_at' => $session->expires_at,
            'payload' => $payload,
            'qr_svg' => base64_encode(QrCode::format('svg')->size(320)->margin(2)->generate($payload)),
        ], 201);
    }

    public function scan(Request $request, QrAttendanceService $service): JsonResponse
    {
        try {
            return response()->json($service->scan($request), 201);
        } catch (RuntimeException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], 422);
        }
    }
}
