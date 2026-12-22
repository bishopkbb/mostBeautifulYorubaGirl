<?php

namespace App\Models;

enum WindowState: string
{
    case Scheduled = 'scheduled';
    case Open = 'open';
    case Grace = 'grace';
    case Closed = 'closed';

    /** The place of the state in the usual run from scheduled to closed. */
    public function order(): int
    {
        return match ($this) {
            self::Scheduled => 0,
            self::Open => 1,
            self::Grace => 2,
            self::Closed => 3,
        };
    }
}
