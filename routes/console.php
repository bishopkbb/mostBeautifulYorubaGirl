<?php

use App\Health\SchedulerHeartbeat;
use Illuminate\Support\Facades\Schedule;

Schedule::call(fn () => app(SchedulerHeartbeat::class)->beat())->name('heartbeat')->everyMinute()->onOneServer();
