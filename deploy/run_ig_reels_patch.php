<?php
declare(strict_types=1);
$base = dirname(__DIR__);
$envFile = $base . '/public_html/private/.env';
$env = [];
foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
    $line = trim($line);
    if ($line === '' || $line[0] === '#' || ! str_contains($line, '=')) continue;
    [$k, $v] = explode('=', $line, 2);
    $env[trim($k)] = trim($v);
}
$pdo = new PDO(
    sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', $env['DB_HOST'] ?? 'localhost', $env['DB_NAME'] ?? ''),
    $env['DB_USER'] ?? '',
    $env['DB_PASS'] ?? '',
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);
foreach ([
    "ALTER TABLE ig_posts ADD COLUMN video_path VARCHAR(255) NULL DEFAULT NULL COMMENT 'Reels pub/ig' AFTER imagem_mime",
    "ALTER TABLE ig_posts ADD COLUMN video_mime VARCHAR(64) NULL DEFAULT NULL AFTER video_path",
] as $stmt) {
    try {
        $pdo->exec($stmt);
        echo "OK: " . substr($stmt, 0, 50) . "…\n";
    } catch (PDOException $e) {
        if (str_contains($e->getMessage(), 'Duplicate column')) {
            echo "SKIP\n";
        } else {
            throw $e;
        }
    }
}
echo "Patch reels OK.\n";
