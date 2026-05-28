<?php
/**
 * Patch: briefing_publico, briefing_tom, briefing_cta em ig_posts.
 * CLI: php deploy/run_ig_briefing_campos_patch.php
 */
declare(strict_types=1);

$base = dirname(__DIR__);
$envFile = $base . '/public_html/private/.env';
if (! is_readable($envFile)) {
    fwrite(STDERR, ".env não encontrado: {$envFile}\n");
    exit(1);
}

$env = [];
foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
    $line = trim($line);
    if ($line === '' || $line[0] === '#' || ! str_contains($line, '=')) {
        continue;
    }
    [$k, $v] = explode('=', $line, 2);
    $env[trim($k)] = trim($v);
}

$pdo = new PDO(
    sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', $env['DB_HOST'] ?? 'localhost', $env['DB_NAME'] ?? ''),
    $env['DB_USER'] ?? '',
    $env['DB_PASS'] ?? '',
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

$sqlPath = __DIR__ . '/sql/patches/ig-briefing-campos-2026.sql';
$sql     = trim((string) file_get_contents($sqlPath));

try {
    $pdo->exec($sql);
    fwrite(STDOUT, "OK: patch ig-briefing-campos aplicado.\n");
} catch (PDOException $e) {
    if (str_contains($e->getMessage(), 'Duplicate column')) {
        fwrite(STDOUT, "SKIP: colunas já existem.\n");
        exit(0);
    }
    fwrite(STDERR, $e->getMessage() . "\n");
    exit(1);
}
