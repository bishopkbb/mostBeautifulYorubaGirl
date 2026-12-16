<?php

namespace App\Translation;

use InvalidArgumentException;
use Normalizer;
use Stringable;

/** A text in English and, when we have it, Yoruba. English is required and is the fallback (D-20). */
final readonly class Translation implements Stringable
{
    private function __construct(private string $english, private ?string $yoruba) {}

    public static function of(string $english, ?string $yoruba = null): self
    {
        $english = self::clean($english);
        $english !== '' || throw new InvalidArgumentException('The English text is required');

        $yoruba = $yoruba === null ? null : self::clean($yoruba);

        return new self($english, $yoruba === '' ? null : $yoruba);
    }

    public function text(?string $locale = null): string
    {
        return ($locale ?? app()->getLocale()) === 'yo' ? $this->yoruba ?? $this->english : $this->english;
    }

    public function hasYoruba(): bool
    {
        return $this->yoruba !== null;
    }

    /** @return array{en: string, yo?: string} */
    public function toArray(): array
    {
        return $this->yoruba === null ? ['en' => $this->english] : ['en' => $this->english, 'yo' => $this->yoruba];
    }

    public function __toString(): string
    {
        return $this->text();
    }

    private static function clean(string $text): string
    {
        $normalised = Normalizer::normalize($text, Normalizer::FORM_C);

        return trim(is_string($normalised) ? $normalised : $text);
    }
}
