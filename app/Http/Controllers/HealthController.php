<?php

namespace App\Http\Controllers;

use App\Health\Health;
use App\Health\SchedulerHeartbeat;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

final class HealthController
{
    public function __invoke(Health $health): JsonResponse
    {
        $checks = array_map(fn (bool $passed) => $passed ? 'ok' : 'fail', $health->checks());
        $healthy = ! in_array('fail', $checks, true);

        return $this->reply(['status' => $healthy ? 'ok' : 'degraded', 'checks' => $checks], $healthy);
    }

    public function scheduler(SchedulerHeartbeat $heartbeat): JsonResponse
    {
        $fresh = $heartbeat->isFresh();

        if (! $fresh) {
            Log::critical('Scheduler heartbeat missing');
        }

        return $this->reply(['status' => $fresh ? 'ok' : 'stale'], $fresh);
    }

    /** @param array<string, mixed> $body */
    private function reply(array $body, bool $healthy): JsonResponse
    {
        return response()->json($body, $healthy ? 200 : 503)->header('Cache-Control', 'no-store, private');
    }
}
