<?php

namespace App\Time;

use Carbon\CarbonInterface;
use Normalizer;

/** Dates and times as visitors read them: in Lagos time and in the language of the page. */
final class Dates
{
    public const ZONE = 'Africa/Lagos';

    /** For example "18 November 2027, 14:00". The Yoruba month names of the date library double a tone mark, which is collapsed here. */
    public static function readable(CarbonInterface $at, bool $withTime = true): string
    {
        $local = $at->copy()->setTimezone(self::ZONE)->locale(app()->getLocale());

        $text = (string) preg_replace('/(\x{0300}|\x{0301}|\x{0323})\1+/u', '$1', $local->translatedFormat($withTime ? 'j F Y, H:i' : 'j F Y'));
        $composed = Normalizer::normalize($text, Normalizer::FORM_C);

        return is_string($composed) ? $composed : $text;
    }
}
