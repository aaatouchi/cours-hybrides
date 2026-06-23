<?php

namespace App\Enums;

enum AttendanceStatus: string
{
    case Present = 'present';
    case Late = 'late';
    case Absent = 'absent';
    case PendingEntry = 'pending_entry';
    case PendingExit = 'pending_exit';
    case LeftEarly = 'left_early';

    public function countsAsAbsent(bool $lateCountsAsAbsent = false): bool
    {
        return match ($this) {
            self::Present => false,
            self::Late => $lateCountsAsAbsent,
            self::Absent, self::PendingEntry, self::PendingExit, self::LeftEarly => true,
        };
    }
}

