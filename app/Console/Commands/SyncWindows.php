<?php

namespace App\Console\Commands;

use App\Windows\SyncWindowStates;
use Illuminate\Console\Command;

final class SyncWindows extends Command
{
    protected $signature = 'windows:sync';

    protected $description = 'Move every window to its state at the database clock and record each change';

    public function handle(SyncWindowStates $sync): int
    {
        $changed = $sync();
        $this->info("$changed window(s) changed state.");

        return self::SUCCESS;
    }
}
