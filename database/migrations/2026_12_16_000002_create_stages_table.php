<?php

use App\Database\Constraints;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stages', function (Blueprint $table) {
            $table->comment('A phase of an edition, such as auditions, camp or the grand finale.');
            $table->id();
            $table->foreignId('edition_id')->constrained()->restrictOnDelete()->comment('The edition the stage belongs to');
            $table->string('kind')->comment('auditions, camp, finale or other');
            $table->jsonb('name')->comment('Translated name, English required');
            $table->unsignedSmallInteger('position')->comment('Order of the stage within its edition, from 1');
            $table->timestampsTz();

            $table->unique(['edition_id', 'position']);
        });

        Constraints::requireEnglish('stages', 'name');
        DB::statement("ALTER TABLE stages ADD CONSTRAINT stages_kind_known CHECK (kind IN ('auditions', 'camp', 'finale', 'other'))");
        DB::statement('ALTER TABLE stages ADD CONSTRAINT stages_position_positive CHECK (position >= 1)');
    }
};
