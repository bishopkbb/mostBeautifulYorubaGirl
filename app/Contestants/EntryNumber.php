<?php

namespace App\Contestants;

use InvalidArgumentException;

/**
 * The number of a contestant as people read it: MBYG, the year of the edition and the running number in the order of
 * approval, for example MBYG-2026-001 (D-79). The only place the format is written, so a screen, a ticket and a vote receipt
 * cannot disagree about it.
 */
final class EntryNumber
{
    public const PREFIX = 'MBYG';

    public static function format(int $year, int $sequence): string
    {
        ($year >= 1000 && $year <= 9999) || throw new InvalidArgumentException('The year of an edition has four digits');
        $sequence >= 1 || throw new InvalidArgumentException('A running number starts at 1');

        return sprintf('%s-%d-%03d', self::PREFIX, $year, $sequence);
    }
}
