<?php

namespace App\Models;

use App\Translation\TranslatedText;
use App\Translation\Translation;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $slug
 * @property Translation $name
 * @property int $year
 * @property string $status
 * @property CarbonImmutable|null $starts_on
 * @property CarbonImmutable|null $ends_on
 */
final class Edition extends Model
{
    use StoresTimestamptz;

    protected $fillable = ['slug', 'name', 'year', 'status', 'starts_on', 'ends_on'];

    protected function casts(): array
    {
        return ['name' => TranslatedText::class, 'starts_on' => 'date', 'ends_on' => 'date'];
    }

    /** @return HasMany<Stage, $this> */
    public function stages(): HasMany
    {
        return $this->hasMany(Stage::class)->orderBy('position');
    }
}
