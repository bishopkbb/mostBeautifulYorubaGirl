<?php

namespace App\Console\Commands;

use App\Database\Backup;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('db:backup {file : Where to write the dump}')]
#[Description('Dump the database as the read-only backup role')]
final class BackupDatabase extends Command
{
    public function handle(Backup $backup): int
    {
        $file = $this->argument('file');
        $backup->dump($file);
        $this->info("Backup written to $file");

        return self::SUCCESS;
    }
}
