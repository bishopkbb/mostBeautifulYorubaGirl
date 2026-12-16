<?php

namespace Tests\Support;

use App\Translation\TranslatedText;
use App\Translation\Translation;
use Illuminate\Database\Eloquent\Model;

/** @property Translation $name */
final class ProbeModel extends Model
{
    protected $table = 'translation_probe';

    public $timestamps = false;

    protected $guarded = [];

    protected function casts(): array
    {
        return ['name' => TranslatedText::class];
    }
}
