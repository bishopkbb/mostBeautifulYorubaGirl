<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/*
 * The scheduler (F4.4) moves each window through scheduled, open, grace and closed and writes down every move. The stored
 * state is only a record of the last move: what decides an order is always the window's own times against the database
 * clock (I-06), so a late or missing scheduler run can make the record late, never make an order wrong.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('windows', function (Blueprint $table) {
            $table->string('state')->default('scheduled')->comment('The state recorded at the last scheduler run: scheduled, open, grace or closed');
            $table->timestampTz('state_changed_at')->nullable()->comment('When the scheduler recorded the current state, in UTC');
        });

        DB::statement("ALTER TABLE windows ADD CONSTRAINT windows_state_known CHECK (state IN ('scheduled', 'open', 'grace', 'closed'))");

        Schema::create('window_transitions', function (Blueprint $table) {
            $table->comment('One row for every change of state of a window, written by the scheduler and never changed afterwards.');
            $table->id();
            $table->foreignId('window_id')->constrained()->restrictOnDelete()->comment('The window that changed state');
            $table->string('from_state')->comment('The state before the change');
            $table->string('to_state')->comment('The state after the change');
            $table->timestampTz('due_at')->comment('The instant the window should have changed, from its own times, in UTC');
            $table->timestampTz('changed_at')->comment('The database clock when the scheduler recorded the change, in UTC');

            $table->index(['window_id', 'id']);
        });

        DB::statement("ALTER TABLE window_transitions ADD CONSTRAINT window_transitions_from_known CHECK (from_state IN ('scheduled', 'open', 'grace', 'closed'))");
        DB::statement("ALTER TABLE window_transitions ADD CONSTRAINT window_transitions_to_known CHECK (to_state IN ('scheduled', 'open', 'grace', 'closed'))");
        DB::statement('ALTER TABLE window_transitions ADD CONSTRAINT window_transitions_state_changes CHECK (from_state <> to_state)');
    }
};
