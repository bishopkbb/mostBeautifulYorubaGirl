<?php

namespace App\Database;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use LogicException;

/** Table privileges of the application roles (3.1). Every table must have a row here, or migrating fails. */
final class Grants
{
    private const READ_WRITE = 'SELECT, INSERT, UPDATE, DELETE';

    private const ROLES = [
        'web' => 'mbyg_web',
        'worker' => 'mbyg_worker',
        'reports' => 'mbyg_admin_reports',
        'backup' => 'mbyg_backup',
    ];

    /** @var array<string, array<string, string>> */
    private const KINDS = [
        'standard' => ['web' => self::READ_WRITE, 'worker' => self::READ_WRITE, 'reports' => 'SELECT', 'backup' => 'SELECT'],
        'append_only' => ['web' => 'SELECT, INSERT', 'worker' => 'SELECT, INSERT', 'reports' => 'SELECT', 'backup' => 'SELECT'],
        'worker_only' => ['worker' => self::READ_WRITE, 'backup' => 'SELECT'],
        'reference' => ['web' => 'SELECT', 'worker' => 'SELECT', 'reports' => 'SELECT', 'backup' => 'SELECT'],
        'internal' => ['backup' => 'SELECT'],
    ];

    /** @var array<string, string> */
    public const POLICY = [
        'migrations' => 'internal',
        'users' => 'standard',
        'failed_jobs' => 'standard',
        'editions' => 'standard',
        'stages' => 'standard',
        'events' => 'standard',
        'windows' => 'standard',
        'window_transitions' => 'append_only',
        'state_codes' => 'reference',
    ];

    /** @param array<string, string> $extra Rows for tables that are not in the policy, used by tests */
    public static function apply(array $extra = []): void
    {
        $policy = self::POLICY + $extra;
        $tables = Schema::getTableListing('public', false);

        $undeclared = array_diff($tables, array_keys($policy));
        if ($undeclared !== []) {
            throw new LogicException('Tables without a grant policy: '.implode(', ', $undeclared));
        }

        $roles = implode(', ', self::ROLES);
        $statements = [];

        foreach ($tables as $table) {
            $quoted = '"'.str_replace('"', '""', $table).'"';
            $kind = self::KINDS[$policy[$table]] ?? throw new LogicException("Unknown grant kind {$policy[$table]} for $table");

            $statements[] = "REVOKE ALL ON TABLE $quoted FROM $roles";
            foreach ($kind as $role => $privileges) {
                $statements[] = "GRANT $privileges ON TABLE $quoted TO ".self::ROLES[$role];
            }
        }

        $statements[] = 'GRANT USAGE, SELECT ON ALL SEQUENCES IN SCHEMA public TO '.self::ROLES['web'].', '.self::ROLES['worker'];
        $statements[] = 'GRANT SELECT ON ALL SEQUENCES IN SCHEMA public TO '.self::ROLES['backup'];

        DB::transaction(function () use ($statements) {
            array_map(DB::statement(...), $statements);
        });
    }
}
