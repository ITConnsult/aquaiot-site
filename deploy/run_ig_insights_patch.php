<?php
/**
 * Patch: colunas de insights em ig_posts.
 * CLI: php deploy/run_ig_insights_patch.php
 */
declare(strict_types=1);

$base = dirname(__DIR__);
$envFile = $base . '/public_html/private/.env';
if (! is_readable($envFile)) {
    fwrite(STDERR, ".env não encontrado\n");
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

$columns = [
    "ig_reach INT UNSIGNED NULL DEFAULT NULL COMMENT 'Alcance' AFTER ig_permalink",
    "ig_views INT UNSIGNED NULL DEFAULT NULL COMMENT 'Views' AFTER ig_reach",
    "ig_saves INT UNSIGNED NULL DEFAULT NULL COMMENT 'Saves' AFTER ig_views",
    "ig_likes INT UNSIGNED NULL DEFAULT NULL COMMENT 'Curtidas' AFTER ig_saves",
    "ig_comments INT UNSIGNED NULL DEFAULT NULL COMMENT 'Comentários' AFTER ig_likes",
    "ig_shares INT UNSIGNED NULL DEFAULT NULL COMMENT 'Partilhas' AFTER ig_comments",
    "insights_at DATETIME NULL DEFAULT NULL COMMENT 'Última sync Meta' AFTER ig_shares",
    "insights_erro VARCHAR(255) NULL DEFAULT NULL AFTER insights_at",
];

foreach ($columns as $def) {
    $stmt = 'ALTER TABLE ig_posts ADD COLUMN ' . $def;
    try {
        $pdo->exec($stmt);
        fwrite(STDOUT, 'OK: ' . substr($def, 0, 40) . "…\n");
    } catch (PDOException $e) {
        if (str_contains($e->getMessage(), 'Duplicate column')) {
            fwrite(STDOUT, 'SKIP: ' . substr($def, 0, 30) . "…\n");
            continue;
        }
        fwrite(STDERR, $e->getMessage() . "\n");
        exit(1);
    }
}

fwrite(STDOUT, "Patch insights concluído.\n");
