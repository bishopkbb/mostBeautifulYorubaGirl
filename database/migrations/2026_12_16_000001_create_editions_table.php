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
        Schema::create('editions', function (Blueprint $table) {
            $table->comment('One run of the pageant. It contains stages.');
            $table->id();
            $table->string('slug')->unique()->comment('Public address of the edition, lower case words joined by hyphens');
            $table->jsonb('name')->comment('Translated name, English required');
            $table->unsignedSmallInteger('year')->comment('Year the edition is held');
            $table->string('status')->default('draft')->comment('draft, published, live, closed or archived');
            $table->date('starts_on')->nullable()->comment('First day of the edition');
            $table->date('ends_on')->nullable()->comment('Last day of the edition');
            $table->timestampsTz();
        });

        Constraints::requireEnglish('editions', 'name');
        DB::statement("ALTER TABLE editions ADD CONSTRAINT editions_slug_format CHECK (slug ~ '^[a-z0-9]+(-[a-z0-9]+)*$')");
        DB::statement("ALTER TABLE editions ADD CONSTRAINT editions_status_known CHECK (status IN ('draft', 'published', 'live', 'closed', 'archived'))");
        DB::statement('ALTER TABLE editions ADD CONSTRAINT editions_dates_in_order CHECK (ends_on IS NULL OR starts_on IS NULL OR ends_on >= starts_on)');
    }
};
