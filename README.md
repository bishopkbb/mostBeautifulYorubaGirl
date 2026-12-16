# MBYG

Most Beautiful Yoruba Girl pageant site. Laravel, PostgreSQL, Redis.

Setup: copy `.env.example` to `.env`, run `composer install`, `php artisan key:generate`, `php artisan migrate`.

## Workers

Queues are `critical`, `messages`, `default` and `low` (7.5). Critical has its own workers, and every queue runs at least two:

    php artisan queue:work redis --queue=critical
    php artisan queue:work redis --queue=messages
    php artisan queue:work redis --queue=default,low
