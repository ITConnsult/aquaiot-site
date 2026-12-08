<?php

declare(strict_types=1);

require_once __DIR__ . '/blog_sitemap.php';

/**
 * Páginas estáticas indexáveis do site marketing (landing + legal).
 * Secções da home (#planos, #contato, etc.) não entram — são a mesma URL `/`.
 *
 * @return list<array{path: string, changefreq: string, priority: string, lastmod: ?string}>
 */
function aquaiot_site_sitemap_core_entries(): array
{
    return [
        ['path' => '/', 'changefreq' => 'weekly', 'priority' => '1.0', 'lastmod' => null],
        ['path' => '/orcamento/', 'changefreq' => 'monthly', 'priority' => '0.8', 'lastmod' => null],
        ['path' => '/privacidade.php', 'changefreq' => 'yearly', 'priority' => '0.3', 'lastmod' => null],
        ...aquaiot_site_sitemap_solucoes_entries(),
    ];
}

/**
 * Páginas de serviço (/solucoes/ e /solucoes/{slug}/), a partir do cadastro em public/solucoes/includes/servicos.php.
 *
 * @return list<array{path: string, changefreq: string, priority: string, lastmod: ?string}>
 */
function aquaiot_site_sitemap_solucoes_entries(): array
{
    $cadastro = dirname(__DIR__) . '/public/solucoes/includes/servicos.php';
    if (! is_readable($cadastro)) {
        return [];
    }
    require_once $cadastro;
    $entries = [['path' => '/solucoes/', 'changefreq' => 'monthly', 'priority' => '0.8', 'lastmod' => null]];
    foreach (aquaiot_servicos() as $s) {
        $entries[] = ['path' => '/solucoes/' . $s['slug'] . '/', 'changefreq' => 'monthly', 'priority' => '0.9', 'lastmod' => null];
    }

    return $entries;
}

/**
 * Todas as entradas do sitemap público (core + blog dinâmico).
 *
 * @return list<array{path: string, changefreq: string, priority: string, lastmod: ?string}>
 */
function aquaiot_site_sitemap_entries(?string $blogRoot = null): array
{
    $core = aquaiot_site_sitemap_core_entries();
    $blog = aquaiot_blog_sitemap_entries($blogRoot);

    return array_merge($core, $blog);
}

/**
 * Resolve lastmod de entradas core a partir de ficheiros no disco.
 *
 * @param list<array{path: string, changefreq: string, priority: string, lastmod: ?string}> $entries
 * @return list<array{path: string, changefreq: string, priority: string, lastmod: string}>
 */
function aquaiot_site_sitemap_apply_lastmod(array $entries, ?string $publicHtmlRoot = null): array
{
    $root = $publicHtmlRoot ?? dirname(__DIR__);
    $idx  = $root . '/index.php';
    $priv = $root . '/privacidade.php';

    foreach ($entries as &$e) {
        if ($e['lastmod'] !== null) {
            continue;
        }
        if ($e['path'] === '/' && is_readable($idx)) {
            $e['lastmod'] = gmdate('Y-m-d', (int) filemtime($idx));
        } elseif ($e['path'] === '/privacidade.php' && is_readable($priv)) {
            $e['lastmod'] = gmdate('Y-m-d', (int) filemtime($priv));
        } elseif (str_starts_with($e['path'], '/solucoes/') && is_readable($f = $root . '/public' . $e['path'] . 'index.php')) {
            $e['lastmod'] = gmdate('Y-m-d', (int) filemtime($f));
        } else {
            $e['lastmod'] = gmdate('Y-m-d');
        }
    }
    unset($e);

    return $entries;
}

/**
 * Audita cobertura do sitemap vs pastas de artigos do blog.
 *
 * @return array{ok:bool, sitemap_count:int, blog_article_count:int, missing_from_sitemap:list<string>, extra_in_sitemap:list<string>, core_paths:list<string>}
 */
function aquaiot_site_sitemap_audit(?string $blogRoot = null, ?string $publicHtmlRoot = null): array
{
    $publicHtmlRoot = $publicHtmlRoot ?? dirname(__DIR__);
    $blogRoot       = $blogRoot ?? ($publicHtmlRoot . '/public/blog');
    $entries        = aquaiot_site_sitemap_apply_lastmod(aquaiot_site_sitemap_entries($blogRoot), $publicHtmlRoot);

    $sitemapPaths = array_map(static fn(array $e): string => $e['path'], $entries);
    $blogSlugs    = [];
    if (is_dir($blogRoot)) {
        foreach (scandir($blogRoot) ?: [] as $entry) {
            if ($entry === '.' || $entry === '..' || $entry === 'includes') {
                continue;
            }
            if (is_file($blogRoot . '/' . $entry . '/index.php') && ! aquaiot_blog_is_redirect($blogRoot . '/' . $entry . '/index.php')) {
                $blogSlugs[] = $entry;
            }
        }
    }
    sort($blogSlugs);

    $blogPaths = array_map(static fn(string $s): string => '/blog/' . $s . '/', $blogSlugs);
    $sitemapBlog = array_values(array_filter($sitemapPaths, static fn(string $p): bool => str_starts_with($p, '/blog/') && $p !== '/blog/'));

    $missing = array_values(array_diff($blogPaths, $sitemapBlog));
    $extra   = array_values(array_diff($sitemapBlog, $blogPaths));

    return [
        'ok'                  => $missing === [] && $extra === [],
        'sitemap_count'       => count($sitemapPaths),
        'blog_article_count'  => count($blogSlugs),
        'missing_from_sitemap'=> $missing,
        'extra_in_sitemap'    => $extra,
        'core_paths'          => array_map(static fn(array $e): string => $e['path'], aquaiot_site_sitemap_core_entries()),
        'sitemap_paths'       => $sitemapPaths,
    ];
}

/**
 * Capa do artigo (gerada com IA pelo admin do blog), se existir: caminho público e arquivo.
 *
 * @return array{path:string, file:string}|null
 */
function aquaiot_blog_cover(string $slug, ?string $publicHtmlRoot = null): ?array
{
    $root = $publicHtmlRoot ?? dirname(__DIR__);
    $slug = basename($slug);
    foreach (['webp', 'jpg'] as $ext) {
        $file = $root . '/image/blog/' . $slug . '.' . $ext;
        if (is_file($file)) {
            return ['path' => '/image/blog/' . $slug . '.' . $ext . '?v=' . filemtime($file), 'file' => $file];
        }
    }

    return null;
}

/**
 * XML do sitemap (com a capa de cada artigo como image:image, que ajuda no Google Imagens).
 *
 * @param list<array{path: string, changefreq: string, priority: string, lastmod: string}> $entries
 */
function aquaiot_site_sitemap_xml(array $entries, string $base): string
{
    $x = static fn(string $s): string => htmlspecialchars($s, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    $out = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
        . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";
    foreach ($entries as $e) {
        $out .= "  <url>\n"
            . '    <loc>' . $x($base . $e['path']) . "</loc>\n"
            . '    <lastmod>' . $x($e['lastmod']) . "</lastmod>\n"
            . '    <changefreq>' . $x($e['changefreq']) . "</changefreq>\n"
            . '    <priority>' . $x($e['priority']) . "</priority>\n";
        if (preg_match('#^/blog/([a-z0-9-]+)/$#', $e['path'], $m) && ($cover = aquaiot_blog_cover($m[1]))) {
            $out .= '    <image:image><image:loc>' . $x($base . strtok($cover['path'], '?')) . "</image:loc></image:image>\n";
        }
        $out .= "  </url>\n";
    }

    return $out . "</urlset>\n";
}

/**
 * Grava o sitemap.xml em disco. O nginx de produção entrega o arquivo estático
 * (public/sitemap.xml → public_html/sitemap.xml) e não passa pelo sitemap.php,
 * então o arquivo precisa ser regravado a cada artigo publicado (e pelo cron diário).
 *
 * @return array{ok:bool, urls:int, file:string, changed:bool, error?:string}
 */
function aquaiot_site_sitemap_write(?string $publicHtmlRoot = null): array
{
    $root = $publicHtmlRoot ?? dirname(__DIR__);
    $file = $root . '/sitemap.xml';
    // Site público (config.php) ou, chamado pelo admin aquaiot-v2, o APP_URL (mesmo domínio).
    $base = rtrim(defined('SITE_URL_PUBLIC') && SITE_URL_PUBLIC !== '' ? SITE_URL_PUBLIC
        : (defined('SITE_URL') ? SITE_URL : (defined('APP_URL') ? APP_URL : 'https://aquaiot.com.br')), '/');
    $entries = aquaiot_site_sitemap_apply_lastmod(aquaiot_site_sitemap_entries($root . '/public/blog'), $root);
    $xml = aquaiot_site_sitemap_xml($entries, $base);
    $atual = is_file($file) ? (string) file_get_contents($file) : '';
    if ($atual === $xml) {
        return ['ok' => true, 'urls' => count($entries), 'file' => $file, 'changed' => false];
    }
    $tmp = $file . '.tmp' . getmypid();
    if (file_put_contents($tmp, $xml) === false || ! rename($tmp, $file)) {
        @unlink($tmp);

        return ['ok' => false, 'urls' => count($entries), 'file' => $file, 'changed' => false, 'error' => 'Falha ao gravar o sitemap.xml'];
    }
    @chmod($file, 0644);

    return ['ok' => true, 'urls' => count($entries), 'file' => $file, 'changed' => true];
}
