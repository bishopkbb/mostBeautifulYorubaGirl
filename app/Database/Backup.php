<?php

namespace App\Database;

use Illuminate\Database\Connection;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Process;
use RuntimeException;

/** Dumps the database as the read-only backup role and proves a dump can be restored (8.3). */
final class Backup
{
    /**
     * Writes a dump and returns the row count of every table at the moment the dump was taken.
     *
     * @return array<string, int>
     */
    public function dump(string $file): array
    {
        $db = DB::connection('backup');
        $db->beginTransaction();

        try {
            $db->statement('SET TRANSACTION ISOLATION LEVEL REPEATABLE READ');
            $snapshot = $db->scalar('SELECT pg_export_snapshot()');
            is_string($snapshot) || throw new RuntimeException('The database gave no snapshot to dump from');
            $counts = $this->counts($db);

            $this->run('pg_dump', 'backup', ['--format=custom', '--no-owner', "--snapshot=$snapshot", "--file=$file"]);
        } finally {
            $db->rollBack();
        }

        return $counts;
    }

    public function restore(string $file, string $database): void
    {
        DB::connection('migrator')->statement("CREATE DATABASE $database");
        $this->run('pg_restore', 'migrator', ['--no-owner', '--exit-on-error', "--dbname=$database", $file]);
    }

    public function drop(string $database): void
    {
        DB::connection('migrator')->statement("DROP DATABASE IF EXISTS $database WITH (FORCE)");
    }

    /**
     * @param  array<string, int>  $counts
     * @return list<string>
     */
    public function problems(array $counts, string $database): array
    {
        config(['database.connections.scratch' => [...config()->array('database.connections.migrator'), 'database' => $database]]);
        DB::purge('scratch');

        $restored = $this->counts(DB::connection('scratch'));
        $problems = [];

        foreach ($counts as $table => $expected) {
            if (! array_key_exists($table, $restored)) {
                $problems[] = "$table is missing";
            } elseif ($restored[$table] !== $expected) {
                $problems[] = "$table has {$restored[$table]} rows, expected $expected";
            }
        }

        DB::purge('scratch');

        return $problems;
    }

    /** @return array<string, int> */
    private function counts(Connection $db): array
    {
        $counts = [];

        foreach ($db->getSchemaBuilder()->getTableListing('public', false) as $table) {
            $counts[$table] = $db->table($table)->count();
        }

        return $counts;
    }

    /** @param list<string> $arguments */
    private function run(string $tool, string $connection, array $arguments): void
    {
        $config = config()->array("database.connections.$connection");
        $directory = config()->string('database.pg_bin');
        $binary = $directory === '' ? $tool : rtrim($directory, '/\\').DIRECTORY_SEPARATOR.$tool;
        $connect = [
            '--host='.Arr::string($config, 'host'),
            '--port='.Arr::string($config, 'port'),
            '--username='.Arr::string($config, 'username'),
        ];

        if ($tool === 'pg_dump') {
            $connect[] = '--dbname='.Arr::string($config, 'database');
        }

        Process::env(['PGPASSWORD' => Arr::string($config, 'password')])
            ->timeout(3600)
            ->run([$binary, ...$connect, ...$arguments])
            ->throw();
    }
}
