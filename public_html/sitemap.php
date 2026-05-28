<?php
/**
 * sitemap.xml dinâmico: mesmas rotas que o sitemap estático, com <loc> no host atual.
 */
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/site_base_url.php';

if (aquaiot_is_staging_host()) {
    aquaiot_send_staging_seo_headers();
    http_response_code(404);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Not found';
    exit;
}

$base = aquaiot_site_canonical_base_url();

/** @var list<array{path: string, changefreq: string, priority: string, lastmod: ?string}> */
$entries = [
    ['path' => '/', 'changefreq' => 'weekly', 'priority' => '1.0', 'lastmod' => null],
    ['path' => '/privacidade.php', 'changefreq' => 'yearly', 'priority' => '0.3', 'lastmod' => null],
    ['path' => '/blog/', 'changefreq' => 'weekly', 'priority' => '0.8', 'lastmod' => '2026-05-12'],
    ['path' => '/blog/individualizacao-consumo-agua-hidrometro-unico-condominio/', 'changefreq' => 'monthly', 'priority' => '0.7', 'lastmod' => '2026-05-10'],
    ['path' => '/blog/assembleia-condominio-agua-dados-sindico/', 'changefreq' => 'monthly', 'priority' => '0.7', 'lastmod' => '2026-05-12'],
    ['path' => '/blog/checklist-gestao-hidrica-mensal-condominio/', 'changefreq' => 'monthly', 'priority' => '0.7', 'lastmod' => '2026-05-05'],
    ['path' => '/blog/fatura-agua-cobrada-errada/', 'changefreq' => 'monthly', 'priority' => '0.7', 'lastmod' => '2026-04-06'],
    ['path' => '/blog/como-detectar-vazamento-condominio/', 'changefreq' => 'monthly', 'priority' => '0.7', 'lastmod' => '2026-03-31'],
    ['path' => '/blog/bomba-dagua-condominio/', 'changefreq' => 'monthly', 'priority' => '0.7', 'lastmod' => '2026-03-24'],
    ['path' => '/blog/falta-dagua-no-condominio/', 'changefreq' => 'monthly', 'priority' => '0.7', 'lastmod' => '2026-03-17'],
    ['path' => '/blog/como-monitorar-reservatorio-condominio/', 'changefreq' => 'monthly', 'priority' => '0.7', 'lastmod' => '2026-03-10'],
];

$idx = __DIR__ . '/index.php';
$priv = __DIR__ . '/privacidade.php';
foreach ($entries as &$e) {
    if ($e['lastmod'] !== null) {
        continue;
    }
    if ($e['path'] === '/' && is_readable($idx)) {
        $e['lastmod'] = gmdate('Y-m-d', (int) filemtime($idx));
    } elseif ($e['path'] === '/privacidade.php' && is_readable($priv)) {
        $e['lastmod'] = gmdate('Y-m-d', (int) filemtime($priv));
    } else {
        $e['lastmod'] = gmdate('Y-m-d');
    }
}
unset($e);

header('Content-Type: application/xml; charset=utf-8');
header('Cache-Control: public, max-age=3600');

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($entries as $e) {
    $loc = $base . $e['path'];
    echo "  <url>\n";
    echo '    <loc>' . htmlspecialchars($loc, ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</loc>\n";
    echo '    <lastmod>' . htmlspecialchars($e['lastmod'], ENT_XML1, 'UTF-8') . "</lastmod>\n";
    echo '    <changefreq>' . htmlspecialchars($e['changefreq'], ENT_XML1, 'UTF-8') . "</changefreq>\n";
    echo '    <priority>' . htmlspecialchars($e['priority'], ENT_XML1, 'UTF-8') . "</priority>\n";
    echo "  </url>\n";
}
echo "</urlset>\n";
