<?php

namespace App\Http\Controllers;

use App\Health\Health;
use Illuminate\Http\JsonResponse;

final class HealthController
{
    public function __invoke(Health $health): JsonResponse
    {
        $checks = array_map(fn (bool $passed) => $passed ? 'ok' : 'fail', $health->checks());
        $healthy = ! in_array('fail', $checks, true);

        return response()
            ->json(['status' => $healthy ? 'ok' : 'degraded', 'checks' => $checks], $healthy ? 200 : 503)
            ->header('Cache-Control', 'no-store, private');
    }
}
