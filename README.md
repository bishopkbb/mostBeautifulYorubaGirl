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
