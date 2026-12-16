<?php

namespace App\Models;

use App\Translation\TranslatedText;
use App\Translation\Translation;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $edition_id
 * @property string $kind
 * @property Translation $name
 * @property int $position
 */
final class Stage extends Model
{
    use StoresTimestamptz;

    protected $fillable = ['edition_id', 'kind', 'name', 'position'];

    protected function casts(): array
    {
        return ['name' => TranslatedText::class];
    }

    /** @return BelongsTo<Edition, $this> */
    public function edition(): BelongsTo
    {
        return $this->belongsTo(Edition::class);
    }

    /** @return HasMany<Event, $this> */
    public function events(): HasMany
    {
        return $this->hasMany(Event::class)->orderBy('starts_at');
    }
}
