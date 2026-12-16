# Build log

One line per finished step of `BUILD-PLAN.md`, with the commit that finished it.

## M0 Build folder and pipeline

| Step | Commit | Note |
|---|---|---|
| 0.1 Repository | 9acf881 | Cloned from the GitHub origin, branch `main` |
| 0.2 Laravel base | 9acf881 | Laravel 13 on PHP 8.3, PostgreSQL, Redis through Predis |
| 0.3 Gate command | 82ff022 | `composer gate`: Pint, Larastan max, Rector dead code, Pest, audit |
| 0.4 Architecture tests | 022ca4c | Debug calls, unsafe functions, controllers and the database |
| 0.5 CI | 149ffd8, then the gitleaks fix | Green on GitHub: gate plus a full-history secret scan |
| 0.6 Commit hook | 149ffd8 | `.githooks/commit-msg`, enabled by `composer hooks` |
| 0.7 Clock | 2d83842 | Laravel `now()` with `Carbon::setTestNow` is the clock. An arch test bans raw time functions |
| 0.8 Paystack simulator | 54caca2 | `tests/Support/PaystackSimulator.php`. Field names to confirm against Paystack (A-02) |
| 0.9 Staging | blocked | Waits for the hosting vendor (8.7) |
| 0.10 Log and README | this file | |

## Local environment

PostgreSQL 18 on port 5433 and Redis (Memurai) on port 6380, started by `C:\Users\USER\dev\mbyg\start.cmd`. Databases `mbyg` and `mbyg_test`.

## M1 Foundation

| Step | Commit | Note |
|---|---|---|
| F1.1 Security headers | 0374c04 | Content policy with a per-request nonce, HSTS on https, frame denial, referrer and permissions policies, secure session cookies. Deferred: the policy report address (needs a route), the bot challenge exception (D-44, vendor not chosen), cache control (F1.8) |
| F1.2 Errors | 0665d7b | `X-Request-Id` on every response and in the log context, one JSON shape (code, message en and yo, request id), one HTML error page. Yoruba strings are machine translation pending the human check (D-65). 422 stays with the framework until F3.4. The page markup is bare until the layout in F2.4 |
| F1.3 Health | b83f88e | `/health` replaces the framework `/up`. Checks PostgreSQL and Redis, 200 or 503, check names only, no cookie, never cached. No rate limit by design: it must still answer when Redis is down (F1.6) |
| F1.4 Queues | 9920a8d | Four named queues on Redis through `QueueName`. Failed jobs go to a `failed_jobs` table, and the unused `jobs` tables were dropped from the scaffold. Per-job time limits and retries are set on each job when jobs arrive. Tests use Redis database 9 |
| F1.5 Scheduler | c1712c6 | A heartbeat task every minute (one server only) writes to Redis. `/health/scheduler` returns 503 and logs `critical` when the beat is older than 90 seconds, kept apart from `/health` so a stopped scheduler does not pull web nodes from rotation. Delivery of the alert needs the monitoring vendor (8.7) and F1.7, F5.6 |
| F1.6 Rate limits | 577a006 | Named limiters in `App\Http\RateLimits` for the application classes of 4.5, counted in Redis, failing closed when Redis is down. A limit whose subject is missing (no contact, no device cookie) is skipped. Not yet defined: exports (needs the staff account, F5), code attempts, payment attempts per order and tickets per order (domain rules, A1 and B). Routes attach limiters with `throttle:name` as they are built. The `device` cookie is set by A1.11 |
| F1.7 Telemetry privacy | e4a3b04 | `Redactor` runs on every log record (single, daily, stderr): context keeps only `request_id` and `exception`, and text is scrubbed of emails, phone numbers, bearer tokens and provider keys. Exceptions are logged as class, scrubbed message and scrubbed trace. Canary tests prove it, including a real thrown error. Not done, waiting on the vendor choice (8.7): the error tracking and uptime services themselves. When chosen, the tracker's `before_send` calls `Redactor::scrub`, and the probes call `/health` and `/health/scheduler`. Production must set `zend.exception_ignore_args=On` (startup check to come with the production-mode check of 6.2). Names cannot be detected by pattern, so new log fields are added to the allowed list on purpose |
| F1.8 Route catalogue | 3350630 | `tests/Support/RouteCatalogue.php` lists every route with its limiter (or a reason for none) and its cache rule. The gate fails on a route with no row, a row with no route, a limiter that does not match, or a public cache rule that does not match. Each new route adds its row in the same commit. The local disk no longer serves files over HTTP (6.2): the `storage/{path}` routes are gone |
| F1.9 Database roles | 4fd750b | The five roles of 3.1, created by a migration only when missing. `Grants::POLICY` gives every table a kind and the grants are rebuilt after each migration, failing on an undeclared table. Tests log in as each role. Connections `migrator` and `reports` added, and the app runs as `mbyg_web` (workers will set `mbyg_worker`). Run migrations with `composer migrate`. The scaffold `sessions` and `password_reset_tokens` tables are gone (sessions are in Redis). Views and functions get their own kinds when they arrive (vote totals view, I-07). Open for F4.3: 3.3 says window decisions use the database clock, while F0.7 reads time through `now()` |
| F1.10 Backup and restore test | 555ca19 | `db:backup` and `db:restore-test` on a snapshot-consistent dump taken as `mbyg_backup`, restored to a scratch database and checked table by table, within the 1 hour of 8.3. Open until the hosting vendor is chosen (8.7): managed point-in-time recovery, the synchronous standby, copies in a second region and a separate account, encryption of the dump with the sealed key, and scheduling the monthly run with an overdue alert. Checks to add when the tables exist: orders against payments (A1), the audit chain (F5.5). After a change to `Grants` without a migration, re-apply grants as the migrator |

| F3.1 Language prefixes | 8947d5f | Public pages answer at `/en/...` and `/yo/...` (`SetLocale`, languages listed in `config('app.locales')`), the root serves English with no redirect, and the device language is never read. URL generation takes the locale from the current page. Error pages follow the first path segment. Open: routes outside the public site (checkout, account, scanner) are not prefixed, so their language is decided in A1.10 and A2 (the buyer chooses at checkout, D-67). The canonical link, the switch and the prompt are layout work (F2.4) |
| F3.2 Translatable text | be19a74 | `Translation` (English required, Yoruba optional, NFC-normalised and trimmed, falls back to English), the `TranslatedText` model cast, and `Constraints::requireEnglish($table, $column)` for migrations, which adds the database check of 3.2. Every table with public text calls it in its migration. The machine-translation flag (K-28) and the dashboard list of missing Yoruba come with the content tables (F6) |
| F3.3 UI string files | 51a9055 | `lang/en` and `lang/yo` hold the interface text, and `LanguageFilesTest` fails the gate on a key missing from either language, an empty string, different `:placeholders` between languages, Yoruba text that is not in normalised form, a key used in code or views that is not defined, or text passed to `__()` instead of a key. The one dynamic key (`errors.$code`) is listed by name and checked through the error codes. Laravel's own messages (validation, auth, pagination) are not published yet: validation comes with F3.4 |
| F3.4 Validation messages | see git log | `lang/en/validation.php` and `lang/yo/validation.php` for the 26 rule messages the architecture needs. A rule that is not listed falls back to the framework's English message, never a raw key, so a new rule needs its two messages added in the same commit (the parity test then insists on both). A failed JSON validation now answers in the uniform error shape, code `validation_failed`, with an `errors` object in the language of the page. Open: JSON endpoints outside the language prefix (checkout, scanner) have no language source yet, so they answer in English until A1.10 decides how the page tells them. Field names (`:attribute`) show the raw field name until forms define `attributes`. Yoruba strings are machine translation pending the human check (D-65) |
