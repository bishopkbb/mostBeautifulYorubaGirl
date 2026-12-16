<?php

namespace App\Models;

/** Writes the offset with every date, so a timestamptz column holds the right instant whatever the database zone (3.2). */
trait StoresTimestamptz
{
    public function getDateFormat(): string
    {
        return 'Y-m-d H:i:sP';
    }
}
