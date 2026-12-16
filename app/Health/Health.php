<?php

namespace App\Health;

use Closure;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Throwable;

final class Health
{
    /** @return array<string, bool> */
    public function checks(): array
    {
        return [
            'database' => $this->passes(fn () => DB::select('select 1')),
            'redis' => $this->passes(fn () => Redis::ping()),
        ];
    }

    private function passes(Closure $probe): bool
    {
        try {
            $probe();

            return true;
        } catch (Throwable $e) {
            report($e);

            return false;
        }
    }
}
