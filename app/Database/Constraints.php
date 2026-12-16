<?php

namespace App\Database;

use Illuminate\Support\Facades\DB;

/** Table rules that Laravel's schema builder cannot express. Used from migrations. */
final class Constraints
{
    /** A translated text column must hold English text, and Yoruba text when it holds any (3.2). */
    public static function requireEnglish(string $table, string $column): void
    {
        $grammar = DB::getSchemaGrammar();
        $name = $grammar->wrap("{$table}_{$column}_en_required");
        $table = $grammar->wrapTable($table);
        $column = $grammar->wrap($column);

        DB::statement("ALTER TABLE $table ADD CONSTRAINT $name CHECK (
            coalesce(jsonb_typeof($column->'en'), '') = 'string'
            AND btrim($column->>'en') <> ''
            AND coalesce(jsonb_typeof($column->'yo'), 'string') = 'string'
        )");
    }
}
