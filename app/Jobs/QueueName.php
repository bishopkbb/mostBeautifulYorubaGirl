<?php

namespace App\Jobs;

enum QueueName: string
{
    case Critical = 'critical';
    case Messages = 'messages';
    case Default = 'default';
    case Low = 'low';
}
