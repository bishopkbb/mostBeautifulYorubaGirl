<?php

namespace App\Health;

use Illuminate\Support\Facades\Redis;

final class SchedulerHeartbeat
{
    private const KEY = 'scheduler:heartbeat';

    private const MAX_AGE_SECONDS = 90;

    public function beat(): void
    {
        Redis::set(self::KEY, now()->getTimestamp());
    }

    public function isFresh(): bool
    {
        $last = Redis::get(self::KEY);

        return is_numeric($last) && now()->getTimestamp() - $last <= self::MAX_AGE_SECONDS;
    }
}
