<?php

namespace App\Console\Commands;

use App\Database\Backup;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Throwable;

#[Signature('db:restore-test')]
#[Description('Restore a fresh dump into a scratch database and check it against the source')]
final class RestoreTest extends Command
{
    private const LIMIT_SECONDS = 3600;

    public function handle(Backup $backup): int
    {
        $database = 'mbyg_restore_'.bin2hex(random_bytes(4));
        $file = tempnam(sys_get_temp_dir(), 'mbyg');
        $started = now();

        try {
            $counts = $backup->dump($file);
            $backup->restore($file, $database);
            $problems = $backup->problems($counts, $database);
        } catch (Throwable $e) {
            $problems = ['The restore could not run: '.$e->getMessage()];
        } finally {
            $backup->drop($database);
            unlink($file);
        }

        $seconds = (int) $started->diffInSeconds(now());
        if ($seconds > self::LIMIT_SECONDS) {
            $problems[] = "It took $seconds seconds, the limit is ".self::LIMIT_SECONDS;
        }

        if ($problems !== []) {
            Log::critical('Restore test failed: '.implode('; ', $problems));
            $this->error('Restore test failed: '.implode('; ', $problems));

            return self::FAILURE;
        }

        Log::info("Restore test passed in $seconds seconds");
        $this->info("Restore test passed in $seconds seconds");

        return self::SUCCESS;
    }
}
