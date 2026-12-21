<?php

use App\Models\Window;
use App\Models\WindowState;
use Carbon\CarbonImmutable;

/** A voting window from 08:00 to 18:00 with five minutes of grace, optionally changed by hand. */
function votingWindow(string $manual = 'none', ?string $manualAt = null, int $grace = 300, string $closes = '2027-12-10 18:00:00'): Window
{
    $window = new Window;
    $window->forceFill([
        'kind' => 'voting',
        'opens_at' => CarbonImmutable::parse('2027-12-10 08:00:00', 'UTC'),
        'closes_at' => CarbonImmutable::parse($closes, 'UTC'),
        'grace_seconds' => $grace,
        'manual_status' => $manual,
        'manual_at' => $manualAt === null ? null : CarbonImmutable::parse($manualAt, 'UTC'),
    ]);

    return $window;
}

function at(string $time): CarbonImmutable
{
    return CarbonImmutable::parse("2027-12-10 $time", 'UTC');
}

it('moves through its states at the exact instants, opening and closing half-open', function (string $time, WindowState $expected) {
    expect(votingWindow()->stateAt(at($time)))->toBe($expected);
})->with([
    'a long time before' => ['00:00:00', WindowState::Scheduled],
    'one microsecond before opening' => ['07:59:59.999999', WindowState::Scheduled],
    'at the opening instant' => ['08:00:00', WindowState::Open],
    'one microsecond after opening' => ['08:00:00.000001', WindowState::Open],
    'one microsecond before closing' => ['17:59:59.999999', WindowState::Open],
    'at the closing instant' => ['18:00:00', WindowState::Grace],
    'one microsecond before the grace ends' => ['18:04:59.999999', WindowState::Grace],
    'at the end of the grace' => ['18:05:00', WindowState::Closed],
    'a long time after' => ['23:59:59', WindowState::Closed],
]);

it('accepts new orders only while open', function (string $time, bool $expected) {
    expect(votingWindow()->acceptsNewOrdersAt(at($time)))->toBe($expected);
})->with([
    'before' => ['07:59:59', false],
    'at opening' => ['08:00:00', true],
    'at the last second' => ['17:59:59', true],
    'at closing' => ['18:00:00', false],
    'in grace' => ['18:02:00', false],
]);

it('has no grace when the grace is zero', function () {
    $window = votingWindow(grace: 0);

    expect($window->stateAt(at('17:59:59.999999')))->toBe(WindowState::Open)
        ->and($window->stateAt(at('18:00:00')))->toBe(WindowState::Closed);
});

it('closes at once when closed early and runs the grace from that moment', function (string $time, WindowState $expected) {
    expect(votingWindow('closed_early', '2027-12-10 12:00:00')->stateAt(at($time)))->toBe($expected);
})->with([
    'just before the early close' => ['11:59:59.999999', WindowState::Open],
    'at the early close' => ['12:00:00', WindowState::Grace],
    'before the early grace ends' => ['12:04:59.999999', WindowState::Grace],
    'after the early grace' => ['12:05:00', WindowState::Closed],
    'at the old closing time' => ['18:00:00', WindowState::Closed],
]);

it('ignores an early close recorded after the window has ended', function () {
    $window = votingWindow('closed_early', '2027-12-10 19:00:00');

    expect($window->stateAt(at('17:59:59')))->toBe(WindowState::Open)
        ->and($window->stateAt(at('18:00:00')))->toBe(WindowState::Grace);
});

it('never opens a window that was cancelled before it opened', function (string $time, WindowState $expected) {
    expect(votingWindow('closed_early', '2027-12-10 07:00:00')->stateAt(at($time)))->toBe($expected);
})->with([
    'before the cancellation' => ['06:59:59', WindowState::Scheduled],
    'at the cancellation' => ['07:00:00', WindowState::Closed],
    'at the planned opening' => ['08:00:00', WindowState::Closed],
    'during the planned window' => ['12:00:00', WindowState::Closed],
]);

it('follows its times again once reopened', function (string $time, WindowState $expected) {
    expect(votingWindow('reopened', '2027-12-10 13:00:00')->stateAt(at($time)))->toBe($expected);
})->with([
    'after the reopening' => ['13:00:00', WindowState::Open],
    'near the end' => ['17:59:59', WindowState::Open],
    'at the closing time' => ['18:00:00', WindowState::Grace],
]);

it('applies an extended end at once', function () {
    $window = votingWindow(closes: '2027-12-10 20:00:00');

    expect($window->stateAt(at('18:00:00')))->toBe(WindowState::Open)
        ->and($window->stateAt(at('20:00:00')))->toBe(WindowState::Grace);
});

it('counts a payment started while open and confirmed before the grace ends', function (string $started, string $confirmed, bool $expected) {
    expect(votingWindow()->countsPayment(at($started), at($confirmed)))->toBe($expected);
})->with([
    'paid at once' => ['12:00:00', '12:00:30', true],
    'started in the last second, paid in grace' => ['17:59:59', '18:04:59', true],
    'started in the last second, paid one microsecond before the grace ends' => ['17:59:59', '18:04:59.999999', true],
    'started in the last second, paid when the grace ends' => ['17:59:59', '18:05:00', false],
    'started at the closing instant' => ['18:00:00', '18:00:01', false],
    'started before opening' => ['07:59:59', '08:00:30', false],
    'started in the grace' => ['18:01:00', '18:02:00', false],
]);

it('counts a payment against an early close from the moment of the close', function (string $confirmed, bool $expected) {
    $window = votingWindow('closed_early', '2027-12-10 12:00:00');

    expect($window->countsPayment(at('11:59:59'), at($confirmed)))->toBe($expected);
})->with([
    'in the early grace' => ['12:04:59', true],
    'after the early grace' => ['12:05:00', false],
]);

it('has four states named as the site and the dashboard show them', function () {
    expect(array_column(WindowState::cases(), 'value'))->toBe(['scheduled', 'open', 'grace', 'closed']);
});
