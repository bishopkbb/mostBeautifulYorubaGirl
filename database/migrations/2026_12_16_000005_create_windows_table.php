<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/*
 * The ticket category scope joins this table in the ticket migration (B1), which also widens the overlap rule.
 * The default grace of 300 seconds is a proposal (D-33): the administrator sets it for each window.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement('CREATE EXTENSION IF NOT EXISTS btree_gist');
        DB::statement('ALTER TABLE events ADD CONSTRAINT events_id_stage_unique UNIQUE (id, stage_id)');

        Schema::create('windows', function (Blueprint $table) {
            $table->comment('A period when one kind of activity is allowed: registration, voting or ticket sales.');
            $table->id();
            $table->foreignId('stage_id')->constrained()->restrictOnDelete()->comment('The stage the window belongs to');
            $table->unsignedBigInteger('event_id')->nullable()->comment('Set when ticket sales are for one event of the stage');
            $table->string('kind')->comment('registration, voting or ticket_sales');
            $table->timestampTz('opens_at')->comment('First instant new orders are accepted, stored in UTC');
            $table->timestampTz('closes_at')->comment('First instant new orders are refused, stored in UTC');
            $table->unsignedInteger('grace_seconds')->default(300)->comment('Time after closing in which a payment started while open still counts');
            $table->string('manual_status')->default('none')->comment('none, closed_early or reopened: the last manual change');
            $table->timestampTz('manual_at')->nullable()->comment('When the last manual change took effect');
            $table->timestampsTz();

            $table->index(['stage_id', 'kind', 'opens_at']);
            $table->foreign(['event_id', 'stage_id'])->references(['id', 'stage_id'])->on('events')->restrictOnDelete();
        });

        DB::statement("ALTER TABLE windows ADD CONSTRAINT windows_kind_known CHECK (kind IN ('registration', 'voting', 'ticket_sales'))");
        DB::statement("ALTER TABLE windows ADD CONSTRAINT windows_event_only_for_tickets CHECK (event_id IS NULL OR kind = 'ticket_sales')");
        DB::statement('ALTER TABLE windows ADD CONSTRAINT windows_closes_after_opens CHECK (closes_at > opens_at)');
        DB::statement('ALTER TABLE windows ADD CONSTRAINT windows_grace_not_negative CHECK (grace_seconds >= 0)');
        DB::statement("ALTER TABLE windows ADD CONSTRAINT windows_manual_status_known CHECK (manual_status IN ('none', 'closed_early', 'reopened'))");
        DB::statement("ALTER TABLE windows ADD CONSTRAINT windows_manual_change_dated CHECK ((manual_status = 'none') = (manual_at IS NULL))");
        DB::statement('ALTER TABLE windows ADD CONSTRAINT windows_no_overlap EXCLUDE USING gist (
            kind WITH =, stage_id WITH =, (coalesce(event_id, 0)) WITH =, tstzrange(opens_at, closes_at) WITH &&
        )');
    }
};
