<?php

namespace App\Http;

use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

final class ErrorResponse
{
    public const CODES = [
        400 => 'bad_request',
        401 => 'unauthenticated',
        403 => 'forbidden',
        404 => 'not_found',
        405 => 'method_not_allowed',
        419 => 'page_expired',
        422 => 'validation_failed',
        429 => 'too_many_requests',
        503 => 'unavailable',
    ];

    public function __invoke(Response $response, Throwable $e, Request $request): Response
    {
        $status = $response->getStatusCode();

        if ($status < 400 || (config('app.debug') && $status >= 500)) {
            return $response;
        }

        $segment = $request->segment(1);
        if (is_string($segment) && in_array($segment, config()->array('app.locales'), true)) {
            app()->setLocale($segment);
        }

        $code = self::CODES[$status] ?? ($status >= 500 ? 'server_error' : 'bad_request');
        $requestId = $request->attributes->getString('request_id');
        $headers = Arr::only($response->headers->all(), ['retry-after', 'allow']);

        if ($request->expectsJson()) {
            $body = [
                'code' => $code,
                'message' => ['en' => trans("errors.$code", [], 'en'), 'yo' => trans("errors.$code", [], 'yo')],
                'request_id' => $requestId,
            ];

            if ($e instanceof ValidationException) {
                $body['errors'] = $e->errors();
            }

            return response()->json($body, $status, $headers);
        }

        $data = ['status' => $status, 'title' => trans("errors.title_$code"), 'message' => trans("errors.$code"), 'requestId' => $requestId];

        // The page is made with the layout of the site. If the layout itself is what failed, a plain page still answers.
        try {
            return response()->view('errors.page', $data, $status, $headers);
        } catch (Throwable) {
            return response()->view('errors.plain', $data, $status, $headers);
        }
    }
}
