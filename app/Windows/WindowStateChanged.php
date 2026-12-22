<?php

namespace App\Windows;

use App\Models\Window;
use App\Models\WindowState;
use Illuminate\Foundation\Events\Dispatchable;

/** Sent after a change of state is saved, so what shows a countdown or a state can be refreshed (F4.5 listens). */
final class WindowStateChanged
{
    use Dispatchable;

    public function __construct(public readonly Window $window, public readonly WindowState $from, public readonly WindowState $to) {}
}
