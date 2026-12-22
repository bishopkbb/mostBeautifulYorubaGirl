<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One change of state of a window. The table only ever gets new rows, so there is no update time.
 *
 * @property int $id
 * @property int $window_id
 * @property WindowState $from_state
 * @property WindowState $to_state
 * @property CarbonImmutable $due_at
 * @property CarbonImmutable $changed_at
 */
final class WindowTransition extends Model
{
    use StoresTimestamptz;

    public $timestamps = false;

    protected $fillable = ['window_id', 'from_state', 'to_state', 'due_at', 'changed_at'];

    protected function casts(): array
    {
        return ['from_state' => WindowState::class, 'to_state' => WindowState::class, 'due_at' => 'immutable_datetime', 'changed_at' => 'immutable_datetime'];
    }

    /** How late the scheduler was, in seconds: zero when it was on time. */
    public function lateBySeconds(): int
    {
        return max(0, (int) $this->due_at->diffInSeconds($this->changed_at, false));
    }

    /** @return BelongsTo<Window, $this> */
    public function window(): BelongsTo
    {
        return $this->belongsTo(Window::class);
    }
}
