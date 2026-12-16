<?php

use Illuminate\Support\Arr;
use Illuminate\Testing\TestResponse;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

pest()->extend(TestCase::class)->in('Feature', 'Unit');

/** @param TestResponse<Response> $response */
function requestIdOf(TestResponse $response): string
{
    return Arr::string($response->headers->all(), 'x-request-id.0');
}
