<?php

use App\Jobs\QueueName;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Redis;
use Tests\Support\FailingJob;
use Tests\Support\RecordingJob;

use function Pest\Laravel\artisan;

uses(RefreshDatabase::class);

beforeEach(function () {
    config(['queue.default' => 'redis']);
    Redis::flushdb();
    RecordingJob::$ran = [];
});

function work(string ...$queues): void
{
    artisan('queue:work', ['connection' => 'redis', '--once' => true, '--queue' => implode(',', $queues)]);
}

it('names the four queues of the design', function () {
    expect(array_column(QueueName::cases(), 'value'))->toBe(['critical', 'messages', 'default', 'low']);
});

it('runs a job on the queue it was sent to', function (QueueName $queue) {
    dispatch(new RecordingJob($queue));
    expect(Queue::size($queue->value))->toBe(1);

    work($queue->value);

    expect(RecordingJob::$ran)->toBe([$queue->value])->and(Queue::size($queue->value))->toBe(0);
})->with(QueueName::cases());

it('keeps money work away from workers of another queue', function () {
    dispatch(new RecordingJob(QueueName::Critical));

    work('messages', 'default', 'low');

    expect(RecordingJob::$ran)->toBe([])->and(Queue::size('critical'))->toBe(1);
});

it('serves queues in the order a worker lists them', function () {
    dispatch(new RecordingJob(QueueName::Low));
    dispatch(new RecordingJob(QueueName::Critical));

    work('critical', 'messages', 'default', 'low');

    expect(RecordingJob::$ran)->toBe(['critical']);
});

it('moves a job that keeps failing to the failed list with its reason', function () {
    dispatch(new FailingJob);

    work('critical');

    $failed = DB::table('failed_jobs')->sole();
    expect($failed->queue)->toBe('critical')->and($failed->exception)->toContain('provider refused');
});
