<?php

namespace App\Models;

enum WindowState: string
{
    case Scheduled = 'scheduled';
    case Open = 'open';
    case Grace = 'grace';
    case Closed = 'closed';
}
