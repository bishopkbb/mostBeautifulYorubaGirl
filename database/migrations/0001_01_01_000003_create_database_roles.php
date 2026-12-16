<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/*
 * Creates the roles of 3.1 when they are missing. In production the infrastructure creates them first
 * and sets their passwords from the secret store, so this only fills the gap in local and test databases.
 */
return new class extends Migration
{
    public function up(): void
    {
        $roles = ['mbyg_web', 'mbyg_worker', 'mbyg_admin_reports', 'mbyg_migrator', 'mbyg_backup'];

        foreach ($roles as $role) {
            DB::unprepared("DO \$\$ BEGIN IF NOT EXISTS (SELECT FROM pg_roles WHERE rolname = '$role') THEN CREATE ROLE $role LOGIN; END IF; END \$\$");
        }

        DB::unprepared('GRANT USAGE ON SCHEMA public TO mbyg_web, mbyg_worker, mbyg_admin_reports, mbyg_backup');
        DB::unprepared('GRANT USAGE, CREATE ON SCHEMA public TO mbyg_migrator');
    }
};
