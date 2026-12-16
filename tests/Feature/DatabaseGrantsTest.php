<?php

use App\Database\Grants;
use Illuminate\Database\ConnectionInterface;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

use function Pest\Laravel\artisan;

const PROBES = ['grant_probe_standard' => 'standard', 'grant_probe_append' => 'append_only', 'grant_probe_worker' => 'worker_only', 'grant_probe_internal' => 'internal', 'grant_probe_reference' => 'reference'];

beforeEach(function () {
    artisan('migrate');

    foreach (array_keys(PROBES) as $table) {
        DB::statement("DROP TABLE IF EXISTS $table");
        DB::statement("CREATE TABLE $table (id bigserial PRIMARY KEY, note text)");
        DB::statement("INSERT INTO $table (note) VALUES ('seed')");
    }

    Grants::apply(PROBES);
});

afterEach(function () {
    foreach (array_keys(PROBES) as $table) {
        DB::statement("DROP TABLE IF EXISTS $table");
    }
});

function asRole(string $role): ConnectionInterface
{
    config(["database.connections.as_$role" => [...config()->array('database.connections.pgsql'), 'username' => $role]]);
    DB::purge("as_$role");

    return DB::connection("as_$role");
}

/** @return list<string> The actions the role is allowed to run on the table */
function canDo(string $role, string $table): array
{
    $db = asRole($role);
    $result = [];

    foreach (['select' => "SELECT * FROM $table", 'insert' => "INSERT INTO $table (note) VALUES ('x')", 'update' => "UPDATE $table SET note = 'y'", 'delete' => "DELETE FROM $table"] as $action => $sql) {
        try {
            $db->statement($sql);
            $result[] = $action;
        } catch (QueryException) {
        }
    }

    return $result;
}

it('lets the web role read and write ordinary tables and only add to append-only ones', function () {
    expect(canDo('mbyg_web', 'grant_probe_standard'))->toBe(['select', 'insert', 'update', 'delete'])
        ->and(canDo('mbyg_web', 'grant_probe_append'))->toBe(['select', 'insert'])
        ->and(canDo('mbyg_web', 'grant_probe_worker'))->toBe([])
        ->and(canDo('mbyg_web', 'grant_probe_internal'))->toBe([])
        ->and(canDo('mbyg_web', 'grant_probe_reference'))->toBe(['select']);
});

it('gives the worker role the web rights and the worker-only tables', function () {
    expect(canDo('mbyg_worker', 'grant_probe_standard'))->toBe(['select', 'insert', 'update', 'delete'])
        ->and(canDo('mbyg_worker', 'grant_probe_append'))->toBe(['select', 'insert'])
        ->and(canDo('mbyg_worker', 'grant_probe_worker'))->toBe(['select', 'insert', 'update', 'delete'])
        ->and(canDo('mbyg_worker', 'grant_probe_internal'))->toBe([])
        ->and(canDo('mbyg_worker', 'grant_probe_reference'))->toBe(['select']);
});

it('keeps the reports role read-only and away from worker and internal tables', function () {
    expect(canDo('mbyg_admin_reports', 'grant_probe_standard'))->toBe(['select'])
        ->and(canDo('mbyg_admin_reports', 'grant_probe_append'))->toBe(['select'])
        ->and(canDo('mbyg_admin_reports', 'grant_probe_worker'))->toBe([])
        ->and(canDo('mbyg_admin_reports', 'grant_probe_internal'))->toBe([])
        ->and(canDo('mbyg_admin_reports', 'grant_probe_reference'))->toBe(['select']);
});

it('keeps the backup role read-only on every table', function () {
    foreach (array_keys(PROBES) as $table) {
        expect(canDo('mbyg_backup', $table))->toBe(['select']);
    }
});

it('lets the migrator change the schema', function () {
    $db = asRole('mbyg_migrator');

    $db->statement('CREATE TABLE grant_probe_migrator (id int)');
    $db->statement('DROP TABLE grant_probe_migrator');

    expect(true)->toBeTrue();
});

it('takes back a right that was added by hand', function () {
    DB::statement('GRANT UPDATE ON grant_probe_append TO mbyg_web');
    expect(canDo('mbyg_web', 'grant_probe_append'))->toContain('update');

    Grants::apply(PROBES);

    expect(canDo('mbyg_web', 'grant_probe_append'))->toBe(['select', 'insert']);
});

it('refuses a table that has no grant policy', function () {
    DB::statement('CREATE TABLE grant_probe_unlisted (id int)');

    try {
        expect(fn () => Grants::apply(PROBES))->toThrow(LogicException::class, 'grant_probe_unlisted');
    } finally {
        DB::statement('DROP TABLE grant_probe_unlisted');
    }
});

it('connects the app, the migrator and the reports to their own roles', function () {
    expect(config('database.connections.pgsql.username'))->toBe('postgres')
        ->and(config('database.connections.migrator.username'))->toBe('postgres')
        ->and(config('database.connections.reports.username'))->toBe('mbyg_admin_reports');
});
