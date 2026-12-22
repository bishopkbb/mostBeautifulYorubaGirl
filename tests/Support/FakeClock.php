<?php

namespace Tests\Support;

use App\Time\Clock;
use Carbon\CarbonImmutable;

/** A clock the test moves by hand, in place of the database clock. */
final class FakeClock implements Clock
{
    public function __construct(private CarbonImmutable $at) {}

    public static function at(string $time): self
    {
        $clock = new self(CarbonImmutable::parse($time)->utc());
        app()->instance(Clock::class, $clock);

        return $clock;
    }

    public function to(string $time): void
    {
        $this->at = CarbonImmutable::parse($time)->utc();
    }

    public function now(): CarbonImmutable
    {
        return $this->at;
    }
}
