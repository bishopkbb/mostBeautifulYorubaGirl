<?php

namespace App\Logging;

use Monolog\LogRecord;
use Monolog\Processor\ProcessorInterface;
use Throwable;

final class Redactor implements ProcessorInterface
{
    private const ALLOWED_CONTEXT = ['request_id', 'exception'];

    private const PATTERNS = [
        '/[A-Za-z0-9._%+\-]+@[A-Za-z0-9.\-]+\.[A-Za-z]{2,}/',
        '/(?<!\d)(?:\+?234|0)[789][01]\d{8}(?!\d)/',
        '/\+\d{10,15}(?!\d)/',
        '/Bearer\s+[A-Za-z0-9\-._~+\/]+=*/i',
        '/\b[sp]k_(?:test|live)_[A-Za-z0-9]+/',
    ];

    public static function scrub(string $text): string
    {
        return preg_replace(self::PATTERNS, '[redacted]', $text) ?? '[redacted]';
    }

    public function __invoke(LogRecord $record): LogRecord
    {
        $context = [];

        foreach (self::ALLOWED_CONTEXT as $key) {
            if (! array_key_exists($key, $record->context)) {
                continue;
            }

            $value = $record->context[$key];
            $context[$key] = $value instanceof Throwable ? self::describe($value) : self::scrub(is_string($value) ? $value : '');
        }

        return $record->with(message: self::scrub($record->message), context: $context);
    }

    private static function describe(Throwable $e): string
    {
        return self::scrub($e::class.': '.$e->getMessage().' in '.$e->getFile().':'.$e->getLine()."\n".$e->getTraceAsString());
    }
}
