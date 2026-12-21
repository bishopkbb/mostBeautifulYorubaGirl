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

    /** The last instant new orders were or will be accepted, as an exclusive end: a manual early close shortens it. */
    public function endsAt(): CarbonImmutable
    {
        return $this->manual_status === 'closed_early' && $this->manual_at !== null
            ? $this->manual_at->min($this->closes_at)
            : $this->closes_at;
    }

    /** Opening and closing are half-open: open from `opens_at` up to, not including, the end. */
    public function stateAt(CarbonImmutable $at): WindowState
    {
        $end = $this->endsAt();

        if ($at < $end) {
            return $at < $this->opens_at ? WindowState::Scheduled : WindowState::Open;
        }

        $neverOpened = $end <= $this->opens_at;

        return ! $neverOpened && $at < $end->addSeconds($this->grace_seconds) ? WindowState::Grace : WindowState::Closed;
    }

    public function acceptsNewOrdersAt(CarbonImmutable $at): bool
    {
        return $this->stateAt($at) === WindowState::Open;
    }

    /** D-33: an order started while open counts if the payment is confirmed before the grace ends. */
    public function countsPayment(CarbonImmutable $startedAt, CarbonImmutable $confirmedAt): bool
    {
        return $this->acceptsNewOrdersAt($startedAt) && $confirmedAt < $this->endsAt()->addSeconds($this->grace_seconds);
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
