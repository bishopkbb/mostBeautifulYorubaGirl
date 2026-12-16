<?php

namespace Tests\Support;

use App\Jobs\QueueName;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

final class RecordingJob implements ShouldQueue
{
    use Queueable;

    /** @var list<string> */
    public static array $ran = [];

    public function __construct(QueueName $queue)
    {
        $this->onQueue($queue);
    }

    public function handle(): void
    {
        self::$ran[] = (string) $this->queue;
    }
}
