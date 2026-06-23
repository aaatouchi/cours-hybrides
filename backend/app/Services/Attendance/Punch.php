<?php

namespace App\Services\Attendance;

use Carbon\CarbonImmutable;

final readonly class Punch
{
    public function __construct(
        public int $etudiantId,
        public CarbonImmutable $time,
        public ?string $deviceId = null,
        public ?string $deviceName = null,
        public string $source = 'biostar',
    ) {
    }
}

