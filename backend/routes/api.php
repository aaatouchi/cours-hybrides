<?php

use App\Http\Controllers\Api\V1\AttendanceController;
use App\Http\Controllers\Api\V1\BiostarConfigController;
use App\Http\Controllers\Api\V1\DashboardController;
use App\Http\Controllers\Api\V1\HybridCourseController;
use App\Http\Controllers\Api\V1\QrAttendanceController;
use App\Http\Controllers\Api\V1\ReferenceController;
use App\Http\Controllers\Api\V1\StudentController;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

RateLimiter::for('qr-scan', function (Request $request) {
    return Limit::perMinute(30)->by($request->ip());
});

$apiMiddleware = array_filter([
    env('API_AUTH_ENABLED', false) ? 'auth:sanctum' : null,
    'context.scope',
    'prevent.db.writes',
]);

Route::prefix('v1')->middleware($apiMiddleware)->group(function () {
    Route::get('dashboard', DashboardController::class);

    Route::apiResource('hybrid-courses', HybridCourseController::class);
    Route::apiResource('students', StudentController::class);
    Route::get('hybrid-courses/{hybridCourse}/students', [StudentController::class, 'forCourse']);
    Route::post('hybrid-courses/{hybridCourse}/students', [StudentController::class, 'syncCourse']);
    Route::patch('hybrid-courses/{hybridCourse}/archive', [HybridCourseController::class, 'archive']);
    Route::patch('hybrid-courses/{hybridCourse}/unarchive', [HybridCourseController::class, 'unarchive']);
    Route::post('hybrid-courses/import-edt', [HybridCourseController::class, 'importEdt']);
 
    Route::get('hybrid-courses/{hybridCourse}/attendance', [AttendanceController::class, 'index']);
    Route::post('hybrid-courses/{hybridCourse}/attendance/refresh', [AttendanceController::class, 'refresh']);
    Route::post('hybrid-courses/{hybridCourse}/attendance/recalculate', [AttendanceController::class, 'recalculate']);
    Route::patch('hybrid-courses/{hybridCourse}/attendance/{etudiant}', [AttendanceController::class, 'override']);

    Route::post('hybrid-courses/{hybridCourse}/qr/generate', [QrAttendanceController::class, 'generate']);
    Route::post('qr/scan', [QrAttendanceController::class, 'scan'])->middleware('throttle:qr-scan');

    Route::get('references/{resource}', [ReferenceController::class, 'index']);
    Route::apiResource('biostar-configs', BiostarConfigController::class)->only(['index', 'store', 'update']);
    Route::post('biostar-configs/{biostarConfig}/test', [BiostarConfigController::class, 'test']);
});
