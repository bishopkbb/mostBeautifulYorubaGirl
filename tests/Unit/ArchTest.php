<?php

arch('no debug calls are left in the code', function () {
    expect(['dd', 'dump', 'var_dump', 'print_r', 'ray'])->not->toBeUsed();
});

arch('no unsafe functions are used', function () {
    expect(['eval', 'exec', 'shell_exec', 'system', 'passthru', 'md5', 'sha1', 'unserialize'])->not->toBeUsed();
});

arch('controllers do not query the database directly', function () {
    expect('App\Http\Controllers')->not->toUse('Illuminate\Support\Facades\DB');
});

arch('time is read through now() only', function () {
    expect(['time', 'date', 'strtotime', 'microtime', 'gmdate', 'DateTime', 'DateTimeImmutable'])
        ->not->toBeUsed();
});
