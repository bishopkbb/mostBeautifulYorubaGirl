<?php

use App\Health\SchedulerHeartbeat;
use Illuminate\Support\Facades\Schedule;

Schedule::call(fn () => app(SchedulerHeartbeat::class)->beat())->name('heartbeat')->everyMinute()->onOneServer();

// Every minute (4.4), on one node: a window opens and closes by the database clock, and the change is recorded.
Schedule::command('windows:sync')->name('windows')->everyMinute()->onOneServer()->withoutOverlapping();
