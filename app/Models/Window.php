<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $stage_id
 * @property int|null $event_id
 * @property string $kind
 * @property CarbonImmutable $opens_at
 * @property CarbonImmutable $closes_at
 * @property int $grace_seconds
 * @property string $manual_status
 * @property CarbonImmutable|null $manual_at
 */
final class Window extends Model
{
    use StoresTimestamptz;

    protected $fillable = ['stage_id', 'event_id', 'kind', 'opens_at', 'closes_at', 'grace_seconds', 'manual_status', 'manual_at'];

    protected function casts(): array
    {
        return ['opens_at' => 'immutable_datetime', 'closes_at' => 'immutable_datetime', 'manual_at' => 'immutable_datetime'];
    }

    /** @return BelongsTo<Stage, $this> */
    public function stage(): BelongsTo
    {
        return $this->belongsTo(Stage::class);
    }

    /** @return BelongsTo<Event, $this> */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }
}
