<?php

use App\Database\Backup;
use App\Database\Grants;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

use function Pest\Laravel\artisan;

const BACKUP_PROBES = ['backup_probe' => 'standard'];

function scratchDatabases(): int
{
    return DB::table('pg_database')->where('datname', 'like', 'mbyg_restore_%')->count();
}

function dumpPath(): string
{
    return sys_get_temp_dir().'/mbyg-backup-'.bin2hex(random_bytes(4)).'.dump';
}

beforeEach(function () {
    artisan('migrate');

    DB::statement('DROP TABLE IF EXISTS backup_probe');
    DB::statement('CREATE TABLE backup_probe (id bigserial PRIMARY KEY, note text NOT NULL)');
    DB::statement("INSERT INTO backup_probe (note) SELECT 'row '||g FROM generate_series(1, 25) g");
    Grants::apply(BACKUP_PROBES);
});

afterEach(fn () => DB::statement('DROP TABLE IF EXISTS backup_probe'));

it('connects the backup as the read-only role', function () {
    expect(config('database.connections.backup.username'))->toBe('mbyg_backup');
});

it('writes a dump that holds the data', function () {
    $file = dumpPath();

    $counts = (new Backup)->dump($file);

    expect(filesize($file))->toBeGreaterThan(0)
        ->and(file_get_contents($file, length: 5))->toBe('PGDMP')
        ->and($counts['backup_probe'])->toBe(25);

    unlink($file);
});

it('restores a dump into a scratch database that matches the source', function () {
    $backup = new Backup;
    $file = dumpPath();
    $counts = $backup->dump($file);

    $backup->restore($file, 'mbyg_restore_manual');

    try {
        expect($backup->problems($counts, 'mbyg_restore_manual'))->toBe([]);
    } finally {
        $backup->drop('mbyg_restore_manual');
        unlink($file);
    }
});

it('reports a restore that does not match the snapshot', function () {
    $backup = new Backup;
    $file = dumpPath();
    $counts = $backup->dump($file);
    $backup->restore($file, 'mbyg_restore_manual');

    try {
        expect($backup->problems([...$counts, 'backup_probe' => 99, 'missing_table' => 1], 'mbyg_restore_manual'))
            ->toBe(['backup_probe has 25 rows, expected 99', 'missing_table is missing']);
    } finally {
        $backup->drop('mbyg_restore_manual');
        unlink($file);
    }
});

it('runs the restore test, leaves no scratch database and logs the result', function () {
    $log = Log::spy();

    expect(Artisan::call('db:restore-test'))->toBe(0);

    expect(scratchDatabases())->toBe(0);
    $log->shouldHaveReceived('info')->once();
});

it('fails the restore test and raises an alert when the restore cannot run', function () {
    $log = Log::spy();
    config(['database.pg_bin' => '/no/such/dir']);

    expect(Artisan::call('db:restore-test'))->toBe(1);

    expect(scratchDatabases())->toBe(0);
    $log->shouldHaveReceived('critical')->once();
});

it('writes a backup file through the command', function () {
    $file = dumpPath();

    expect(Artisan::call('db:backup', ['file' => $file]))->toBe(0);

    expect(filesize($file))->toBeGreaterThan(0);
    unlink($file);
});
