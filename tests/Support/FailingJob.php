<?php

namespace Tests\Support;

use App\Jobs\QueueName;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use RuntimeException;

final class FailingJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 1;

    public function __construct()
    {
        $this->onQueue(QueueName::Critical);
    }

    public function handle(): void
    {
        throw new RuntimeException('provider refused');
    }
}
