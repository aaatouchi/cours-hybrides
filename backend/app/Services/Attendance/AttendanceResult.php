<?php

namespace App\Services\Attendance;

use App\Enums\AttendanceStatus;
use Carbon\CarbonImmutable;

final readonly class AttendanceResult
{
    public function __construct(
        public int $etudiantId,
        public AttendanceStatus $status,
        public ?CarbonImmutable $punchIn = null,
        public ?CarbonImmutable $punchOut = null,
        public ?CarbonImmutable $punchTime = null,
        public ?string $deviceName = null,
        public string $source = 'biostar',
    ) {
    }
}

