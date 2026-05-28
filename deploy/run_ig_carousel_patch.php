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
$steps = [
    "ALTER TABLE ig_posts ADD COLUMN media_type VARCHAR(16) NOT NULL DEFAULT 'feed' COMMENT 'feed|carousel' AFTER estado",
    file_get_contents(__DIR__ . '/sql/patches/ig-carousel-2026.sql'),
];
foreach ($steps as $sql) {
    $sql = trim((string) $sql);
    if (str_contains($sql, 'CREATE TABLE')) {
        try { $pdo->exec($sql); echo "OK: ig_post_media\n"; } catch (PDOException $e) {
            if (str_contains($e->getMessage(), 'already exists')) echo "SKIP: table\n";
            else throw $e;
        }
        continue;
    }
    try { $pdo->exec($sql); echo "OK: media_type\n"; } catch (PDOException $e) {
        if (str_contains($e->getMessage(), 'Duplicate column')) echo "SKIP: media_type\n";
        else throw $e;
    }
}
echo "Patch carrossel concluído.\n";
