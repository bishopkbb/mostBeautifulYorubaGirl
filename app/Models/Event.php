<?php

namespace App\Models;

use App\Translation\TranslatedText;
use App\Translation\Translation;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $stage_id
 * @property Translation $name
 * @property string $venue
 * @property CarbonImmutable $starts_at
 * @property CarbonImmutable $ends_at
 */
final class Event extends Model
{
    use StoresTimestamptz;

    protected $fillable = ['stage_id', 'name', 'venue', 'starts_at', 'ends_at'];

    protected function casts(): array
    {
        return ['name' => TranslatedText::class, 'starts_at' => 'datetime', 'ends_at' => 'datetime'];
    }

    /** @return BelongsTo<Stage, $this> */
    public function stage(): BelongsTo
    {
        return $this->belongsTo(Stage::class);
    }
}
