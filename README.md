# MBYG

Most Beautiful Yoruba Girl pageant site. Laravel, PostgreSQL, Redis.

Setup: copy `.env.example` to `.env`, run `composer install`, `php artisan key:generate`, `php artisan migrate`.

## Workers

Queues are `critical`, `messages`, `default` and `low` (7.5). Critical has its own workers, and every queue runs at least two:

    php artisan queue:work redis --queue=critical
    php artisan queue:work redis --queue=messages
    php artisan queue:work redis --queue=default,low

## Scheduler

One instance runs `php artisan schedule:work` (or cron calls `php artisan schedule:run` every minute). An uptime probe should call `/health/scheduler` every minute: it returns 503 when the last heartbeat is older than 90 seconds.

## Database roles

The app never connects as the database owner (3.1). Roles: `mbyg_web` (web process), `mbyg_worker` (workers and scheduler), `mbyg_admin_reports` (reports connection), `mbyg_migrator` (releases) and `mbyg_backup`. In production the infrastructure creates the roles and sets their passwords from the secret store. Locally the first migration creates them, and the migrator is the database owner (`DB_MIGRATOR_USERNAME=postgres`).

Run migrations with `composer migrate`. Every table needs a row in `App\Database\Grants::POLICY` (`standard`, `append_only`, `worker_only` or `internal`), or migrating stops. Grants are rebuilt from that list after every migration.

## Backups and the restore test

`php artisan db:backup <file>` writes a custom-format dump as the read-only `mbyg_backup` role, from one consistent snapshot. `php artisan db:restore-test` dumps, restores into a scratch database, compares every table's row count with the snapshot, drops the scratch database and logs the result (`critical` on failure, and when it takes over an hour). Set `PG_BIN` to the folder of `pg_dump` and `pg_restore` when they are not on the PATH, and keep their major version equal to the server's. Run the restore test monthly and before every edition's windows (8.3).
