<?php

namespace App\Models;

use App\Translation\TranslatedText;
use App\Translation\Translation;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $code
 * @property Translation $name
 */
final class StateCode extends Model
{
    protected $primaryKey = 'code';

    protected $keyType = 'string';

    public $incrementing = false;

    public $timestamps = false;

    protected function casts(): array
    {
        return ['name' => TranslatedText::class];
    }
}
