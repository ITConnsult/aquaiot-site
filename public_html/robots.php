<?php
/**
 * robots.txt dinâmico: bloqueia homolog (hmlg/hmlq); produção permite crawl + sitemap.
 */
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/site_base_url.php';

header('Content-Type: text/plain; charset=utf-8');
header('Cache-Control: public, max-age=86400');

if (aquaiot_is_staging_host()) {
    aquaiot_send_staging_seo_headers();
    echo "User-agent: *\n";
    echo "Disallow: /\n";
    exit;
}

$base = aquaiot_site_canonical_base_url();

echo "User-agent: *\n";
echo "Disallow: /wp-admin/\n\n";
echo 'Sitemap: ' . $base . "/sitemap.xml\n";
