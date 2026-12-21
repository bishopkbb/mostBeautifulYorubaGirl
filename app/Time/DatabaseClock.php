<?php

namespace App\Time;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use RuntimeException;

final class DatabaseClock implements Clock
{
    public function now(): CarbonImmutable
    {
        $time = DB::scalar('SELECT clock_timestamp()');
        is_string($time) || throw new RuntimeException('The database gave no time');

        return CarbonImmutable::parse($time)->utc();
    }
}
