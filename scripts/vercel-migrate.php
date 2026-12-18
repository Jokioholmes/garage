<?php

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\DB;

$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

if (config('database.default') !== 'pgsql') {
    fwrite(STDERR, "Vercel runtime requires PostgreSQL; configure DATABASE_URL or DB_URL.\n");
    exit(1);
}

$pdo = DB::connection()->getPdo();
$lockId = 874209125177;
$pdo->query("SELECT pg_advisory_lock({$lockId})");

try {
    passthru(escapeshellarg(PHP_BINARY).' '.escapeshellarg(base_path('artisan')).' migrate --force --no-interaction', $status);

    if ($status !== 0) {
        exit($status);
    }
} finally {
    $pdo->query("SELECT pg_advisory_unlock({$lockId})");
}
