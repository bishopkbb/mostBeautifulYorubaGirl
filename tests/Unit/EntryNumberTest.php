<?php

use App\Contestants\EntryNumber;

it('writes MBYG, the year and the running number in three digits', function (int $year, int $sequence, string $expected) {
    expect(EntryNumber::format($year, $sequence))->toBe($expected);
})->with([
    'the first of 2026' => [2026, 1, 'MBYG-2026-001'],
    'the twelfth of 2026' => [2026, 12, 'MBYG-2026-012'],
    'the first of the next year' => [2027, 1, 'MBYG-2027-001'],
    'the hundredth' => [2026, 100, 'MBYG-2026-100'],
    'past a thousand the number simply grows' => [2026, 1234, 'MBYG-2026-1234'],
]);

it('follows the year, so two editions never share a number', function () {
    expect(EntryNumber::format(2026, 7))->not->toBe(EntryNumber::format(2027, 7));
});

it('refuses a year that is not four digits and a running number below one', function (int $year, int $sequence) {
    EntryNumber::format($year, $sequence);
})->with([
    'year 26' => [26, 1],
    'year 20260' => [20260, 1],
    'running number 0' => [2026, 0],
    'a negative number' => [2026, -3],
])->throws(InvalidArgumentException::class);
