<?php

namespace Tests\Support;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;

/**
 * Stands in for Paystack in tests. Field and header names follow Paystack's public
 * documentation as remembered and must be confirmed against it (assumption A-02).
 */
final class PaystackSimulator
{
    public const SECRET = 'sk_test_simulator';

    /** @var array<string, array{amount: int, status: string}> */
    private array $reported = [];

    private bool $down = false;

    public function reports(string $reference, int $amountKobo, string $status = 'success'): self
    {
        $this->reported[$reference] = ['amount' => $amountKobo, 'status' => $status];

        return $this;
    }

    public function timesOut(): self
    {
        $this->down = true;

        return $this;
    }

    public function fakeApi(): void
    {
        Http::fake([
            'api.paystack.co/transaction/initialize' => fn (Request $request) => $this->respond(fn () => $this->initialisation(Arr::string($request->data(), 'reference'))),
            'api.paystack.co/transaction/verify/*' => fn (Request $request) => $this->respond(fn () => $this->verification(basename($request->url()))),
        ]);
    }

    /** @return array{body: string, headers: array<string, string>} */
    public function notice(string $reference, int $eventId, string $event = 'charge.success'): array
    {
        $body = json_encode([
            'event' => $event,
            'data' => ['id' => $eventId, 'reference' => $reference],
        ], JSON_THROW_ON_ERROR);

        return ['body' => $body, 'headers' => ['x-paystack-signature' => hash_hmac('sha512', $body, self::SECRET)]];
    }

    /** @return array{body: string, headers: array<string, string>} */
    public function forgedNotice(string $reference, int $eventId): array
    {
        $notice = $this->notice($reference, $eventId);
        $notice['headers']['x-paystack-signature'] = hash_hmac('sha512', $notice['body'], 'another-secret');

        return $notice;
    }

    private function respond(callable $response): mixed
    {
        if ($this->down) {
            throw new ConnectionException('Paystack timed out');
        }

        return $response();
    }

    private function initialisation(string $reference): mixed
    {
        return Http::response([
            'status' => true,
            'data' => ['authorization_url' => 'https://checkout.paystack.test/'.$reference, 'reference' => $reference],
        ]);
    }

    private function verification(string $reference): mixed
    {
        if (! isset($this->reported[$reference])) {
            return Http::response(['status' => false, 'message' => 'Transaction reference not found'], 404);
        }

        return Http::response([
            'status' => true,
            'data' => [
                'reference' => $reference,
                'status' => $this->reported[$reference]['status'],
                'amount' => $this->reported[$reference]['amount'],
                'currency' => 'NGN',
            ],
        ]);
    }
}
