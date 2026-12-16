<?php

namespace App\Translation;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use InvalidArgumentException;

/**
 * A JSON column holding `{"en": "...", "yo": "..."}`, read as a Translation.
 *
 * @implements CastsAttributes<Translation, Translation|array{en: string, yo?: string|null}>
 */
final class TranslatedText implements CastsAttributes
{
    public function get(Model $model, string $key, mixed $value, array $attributes): Translation
    {
        is_string($value) || throw new InvalidArgumentException("$key holds no translated text");
        $texts = json_decode($value, true, flags: JSON_THROW_ON_ERROR);
        is_array($texts) || throw new InvalidArgumentException("$key holds no translated text");

        return Translation::of(Arr::string($texts, 'en'), isset($texts['yo']) ? Arr::string($texts, 'yo') : null);
    }

    public function set(Model $model, string $key, mixed $value, array $attributes): string
    {
        if (is_array($value)) {
            $value = Translation::of(Arr::string($value, 'en'), isset($value['yo']) ? Arr::string($value, 'yo') : null);
        }

        $value instanceof Translation || throw new InvalidArgumentException("$key needs a Translation or an array with en and yo");

        return json_encode($value->toArray(), JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
    }
}
