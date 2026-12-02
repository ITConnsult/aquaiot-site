#!/usr/bin/env php
<?php
/**
 * AquaIOT — Cron: regrava o sitemap.xml (o nginx entrega o arquivo estático) e,
 * se mudou, reenvia ao Google Search Console. Roda 1x por dia; a publicação de
 * artigos pelo admin já regrava na hora — este cron cobre artigos editados à mão.
 * Fica fora da pasta pública (public/).
 */
declare(strict_types=1);

if (php_sapi_name() !== 'cli') {
    http_response_code(403);
    exit;
}

require_once __DIR__ . '/aquaiot-v2/config.php';
require_once __DIR__ . '/includes/site_sitemap.php';
require_once __DIR__ . '/aquaiot-v2/lib/Seo/GoogleSearchConsoleNotifier.php';

$log = static fn(string $m) => print('[' . date('Y-m-d H:i:s') . '] ' . $m . PHP_EOL);

$r = aquaiot_site_sitemap_write();
if (! $r['ok']) {
    $log('ERRO: ' . ($r['error'] ?? 'sitemap'));
    exit(1);
}
$log("sitemap: {$r['urls']} URLs" . ($r['changed'] ? ' (atualizado)' : ' (sem mudança)'));

$audit = aquaiot_site_sitemap_audit();
if (! $audit['ok']) {
    $log('AVISO: faltando=' . implode(',', $audit['missing_from_sitemap']) . ' sobrando=' . implode(',', $audit['extra_in_sitemap']));
}

if ($r['changed'] || in_array('--enviar', $argv, true)) {
    $g = GoogleSearchConsoleNotifier::submitSitemap();
    $log('Search Console: ' . (($g['ok'] ?? false) ? 'sitemap enviado' : 'falhou (' . ($g['code'] ?? '?') . ') — a conta de serviço precisa ser proprietária da propriedade no Search Console'));
}
