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
        Schema::create('events', function (Blueprint $table) {
            $table->comment('A dated happening at a venue within a stage, for which tickets can be sold.');
            $table->id();
            $table->uuid('public_id')->default(DB::raw('gen_random_uuid()'))->unique()->comment('Random identifier used in public addresses');
            $table->foreignId('stage_id')->index()->constrained()->restrictOnDelete()->comment('The stage the event belongs to');
            $table->jsonb('name')->comment('Translated name, English required');
            $table->string('venue')->comment('Name and place of the venue');
            $table->timestampTz('starts_at')->comment('Start of the event, stored in UTC');
            $table->timestampTz('ends_at')->comment('End of the event, stored in UTC');
            $table->timestampsTz();
        });

        Constraints::requireEnglish('events', 'name');
        DB::statement('ALTER TABLE events ADD CONSTRAINT events_ends_after_start CHECK (ends_at > starts_at)');
    }
};
