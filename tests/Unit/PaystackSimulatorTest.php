<?php

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Tests\Support\PaystackSimulator;

it('signs a notice over its raw body', function () {
    $notice = (new PaystackSimulator)->notice('ord_1-1', 77);

    expect($notice['headers']['x-paystack-signature'])
        ->toBe(hash_hmac('sha512', $notice['body'], PaystackSimulator::SECRET));
});

it('sends a repeated notice with the same event id and body', function () {
    $simulator = new PaystackSimulator;

    expect($simulator->notice('ord_1-1', 77))->toBe($simulator->notice('ord_1-1', 77));
});

it('signs a forged notice with a different secret', function () {
    $notice = (new PaystackSimulator)->forgedNotice('ord_1-1', 77);

    expect($notice['headers']['x-paystack-signature'])
        ->not->toBe(hash_hmac('sha512', $notice['body'], PaystackSimulator::SECRET));
});

it('verifies a reference with the amount and status it was given', function () {
    (new PaystackSimulator)->reports('ord_1-1', 500000, 'failed')->fakeApi();

    $data = Http::get('https://api.paystack.co/transaction/verify/ord_1-1')->json('data');

    expect($data)->toMatchArray(['reference' => 'ord_1-1', 'amount' => 500000, 'status' => 'failed', 'currency' => 'NGN']);
});

it('reports an unknown reference as not found', function () {
    (new PaystackSimulator)->fakeApi();

    expect(Http::get('https://api.paystack.co/transaction/verify/missing')->status())->toBe(404);
});

it('echoes our reference when a transaction is initialised', function () {
    (new PaystackSimulator)->fakeApi();

    $response = Http::post('https://api.paystack.co/transaction/initialize', ['reference' => 'ord_1-1', 'amount' => 500000]);

    expect($response->json('data.reference'))->toBe('ord_1-1');
});

it('can time out', function () {
    (new PaystackSimulator)->timesOut()->fakeApi();

    Http::get('https://api.paystack.co/transaction/verify/ord_1-1');
})->throws(ConnectionException::class);
