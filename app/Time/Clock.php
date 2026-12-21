<?php

namespace App\Time;

use Carbon\CarbonImmutable;

/** The time that decides windows, holds and expiries. It comes from the database, never from a web node or a browser (3.3). */
interface Clock
{
    public function now(): CarbonImmutable;
}
