<?php
/**
 * Executa deploy/sql/aq-perfis-planos-granular.sql via PDO (evita MYSQL_PWD / ; na password).
 * CLI: php deploy/run_perfis_planos_migration.php
 */
declare(strict_types=1);

$base = dirname(__DIR__);
$envFile = $base . '/public_html/private/.env';
if (!is_readable($envFile)) {
    fwrite(STDERR, "Ficheiro .env não encontrado ou ilegível: {$envFile}\n");
    exit(1);
}

$env = [];
foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
    $line = trim($line);
    if ($line === '' || $line[0] === '#' || !str_contains($line, '=')) {
        continue;
    }
    [$k, $v] = explode('=', $line, 2);
    $env[trim($k)] = trim($v);
}

$dbName = $env['DB_NAME'] ?? '';
$dbUser = $env['DB_USER'] ?? '';
$dbPass = $env['DB_PASS'] ?? '';
if ($dbName === '' || $dbUser === '') {
    fwrite(STDERR, "DB_NAME / DB_USER em falta no .env\n");
    exit(1);
}

$hosts = array_values(array_unique(array_filter([
    $env['DB_HOST'] ?? 'localhost',
    '127.0.0.1',
])));

$pdo = null;
$lastErr = '';
foreach ($hosts as $host) {
    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', $host, $dbName);
    try {
        $pdo = new PDO($dsn, $dbUser, $dbPass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        fwrite(STDOUT, "Ligado a {$host} / {$dbName}\n");
        break;
    } catch (PDOException $e) {
        $lastErr = $e->getMessage();
    }
}
if (!$pdo) {
    fwrite(STDERR, "Falha de ligação à BD: {$lastErr}\n");
    exit(1);
}

$sqlPath = __DIR__ . '/sql/aq-perfis-planos-granular.sql';
if (!is_readable($sqlPath)) {
    fwrite(STDERR, "SQL em falta: {$sqlPath}\n");
    exit(1);
}

$raw = file_get_contents($sqlPath);
$raw = preg_replace('/^\s*--[^\n]*$/m', '', $raw);
$chunks = preg_split('/;\s*\n/', trim($raw));
$n = 0;
foreach ($chunks as $stmt) {
    $stmt = trim($stmt);
    if ($stmt === '') {
        continue;
    }
    $pdo->exec($stmt . ';');
    $n++;
}
fwrite(STDOUT, "OK: {$n} instruções executadas.\n");
