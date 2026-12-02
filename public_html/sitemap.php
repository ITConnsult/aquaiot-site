<?php
/**
 * sitemap.xml dinâmico: mesmas rotas que o sitemap estático, com <loc> no host atual.
 */
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/site_base_url.php';
require_once __DIR__ . '/includes/site_sitemap.php';

if (aquaiot_is_staging_host()) {
    aquaiot_send_staging_seo_headers();
    http_response_code(404);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Not found';
    exit;
}

$base = aquaiot_site_canonical_base_url();

$entries = aquaiot_site_sitemap_apply_lastmod(aquaiot_site_sitemap_entries());

header('Content-Type: application/xml; charset=utf-8');
header('Cache-Control: public, max-age=3600');

echo aquaiot_site_sitemap_xml($entries, $base);
