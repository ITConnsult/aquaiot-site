<?php
/**
 * Raiz do docroot `public/`: delega para a landing no diretório pai (public_html/index.php).
 *
 * Com Nginx `try_files $uri $uri/ /index.php`, pedidos a caminhos inexistentes caem aqui com
 * REQUEST_URI ≠ / — nesse caso deve ser 404 real, não a homepage (evita soft-404 / 200).
 */
declare(strict_types=1);

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
if ($path === false || $path === null || $path === '') {
    $path = '/';
}

$frontControllerPaths = ['/', '/index.php'];
if (!in_array($path, $frontControllerPaths, true)) {
    require dirname(__DIR__) . '/404.php';
    exit;
}

require __DIR__ . '/../index.php';
