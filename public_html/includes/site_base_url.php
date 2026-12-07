<?php
/**
 * URL pública do site (canonical, OG, robots, sitemap) — mesma regra que index.php e privacidade.php.
 * Requer config.php carregado antes (define SITE_URL e SITE_URL_PUBLIC).
 */
declare(strict_types=1);

/** Hosts de produção (indexáveis). Qualquer outro *.aquaiot.com.br é tratado como homolog/staging. */
function aquaiot_production_hosts(): array
{
    return ['aquaiot.com.br', 'www.aquaiot.com.br'];
}

/**
 * Homologação, dev e pré-produção — não devem ser indexados (hmlg, hmlq, etc.).
 */
function aquaiot_is_staging_host(?string $host = null): bool
{
    $host = strtolower(trim($host ?? ($_SERVER['HTTP_HOST'] ?? '')));
    if ($host === '') {
        return false;
    }

    if (in_array($host, aquaiot_production_hosts(), true)) {
        return false;
    }

    if ($host === 'localhost' || str_contains($host, '.local') || str_ends_with($host, '.test')) {
        return true;
    }

    if (preg_match('/^(hmlg|hmlq|homolog|staging|dev|test)\./i', $host)) {
        return true;
    }

    // Ex.: hmlg.aquaiot.com.br — subdomínio que não é www/produção
    if (preg_match('/\.aquaiot\.com\.br$/i', $host)) {
        return true;
    }

    return false;
}

function aquaiot_seo_robots_content(): string
{
    return aquaiot_is_staging_host() ? 'noindex, nofollow' : 'index, follow';
}

/** Header HTTP reforçando bloqueio em crawlers que ignoram meta robots. */
function aquaiot_send_staging_seo_headers(): void
{
    if (!aquaiot_is_staging_host() || headers_sent()) {
        return;
    }
    header('X-Robots-Tag: noindex, nofollow', true);
}

function aquaiot_site_base_url(): string
{
    if (!defined('SITE_URL')) {
        throw new LogicException('Carregue config.php antes de aquaiot_site_base_url().');
    }
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
        || (isset($_SERVER['SERVER_PORT']) && (string) $_SERVER['SERVER_PORT'] === '443');
    $detected = (!empty($_SERVER['HTTP_HOST']))
        ? (($https ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'])
        : rtrim(SITE_URL, '/');
    return (defined('SITE_URL_PUBLIC') && SITE_URL_PUBLIC !== '')
        ? rtrim(SITE_URL_PUBLIC, '/')
        : $detected;
}

/** Canonical e OG devem apontar para produção quando o pedido vem de homolog. */
function aquaiot_site_canonical_base_url(): string
{
    // Produção (com ou sem www, por http ou https) e homolog: sempre o endereço oficial em https.
    // O www redireciona 301 na Cloudflare; sem isso o canonical saía em http:// quando o acesso era por http.
    $host = preg_replace('/:\d+$/', '', strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''))); // sem a porta (":80" no acesso por http)
    if (aquaiot_is_staging_host() || in_array($host, aquaiot_production_hosts(), true)) {
        return rtrim(SITE_URL, '/');
    }
    return aquaiot_site_base_url();
}
