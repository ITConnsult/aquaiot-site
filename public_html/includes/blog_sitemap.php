<?php

declare(strict_types=1);

/**
 * Entradas do sitemap para /blog/ e artigos (pastas com index.php).
 *
 * @return list<array{path: string, changefreq: string, priority: string, lastmod: string}>
 */
function aquaiot_blog_sitemap_entries(?string $blogRoot = null): array
{
    $blogRoot = $blogRoot ?? (dirname(__DIR__) . '/public/blog');
    $entries  = [];

    $blogIndex = $blogRoot . '/index.php';
    $blogLastmod = is_readable($blogIndex) ? (int) filemtime($blogIndex) : 0;
    $pubFile     = $blogRoot . '/includes/artigos_publicados.php';
    if (is_readable($pubFile)) {
        $blogLastmod = max($blogLastmod, (int) filemtime($pubFile));
    }

    if (is_readable($blogIndex)) {
        $entries[] = [
            'path'       => '/blog/',
            'changefreq' => 'weekly',
            'priority'   => '0.8',
            'lastmod'    => gmdate('Y-m-d', $blogLastmod),
        ];
    }

    if (! is_dir($blogRoot)) {
        return $entries;
    }

    $slugs = [];
    foreach (scandir($blogRoot) ?: [] as $entry) {
        if ($entry === '.' || $entry === '..' || $entry === 'includes') {
            continue;
        }
        $idx = $blogRoot . '/' . $entry . '/index.php';
        if (! is_file($idx) || aquaiot_blog_is_redirect($idx)) {
            continue; // pasta antiga que só redireciona (301) para o endereço novo
        }
        $slugs[$entry] = $idx;
    }
    ksort($slugs, SORT_STRING);

    foreach ($slugs as $slug => $idx) {
        $lastmod = aquaiot_blog_article_lastmod($idx);
        $blogLastmod = max($blogLastmod, (int) strtotime($lastmod . ' UTC'));
        $entries[] = [
            'path'       => '/blog/' . $slug . '/',
            'changefreq' => 'monthly',
            'priority'   => '0.7',
            'lastmod'    => $lastmod,
        ];
    }

    if ($entries !== [] && isset($entries[0]['path']) && $entries[0]['path'] === '/blog/') {
        $entries[0]['lastmod'] = gmdate('Y-m-d', $blogLastmod);
    }

    return $entries;
}

function aquaiot_blog_article_lastmod(string $indexPath): string
{
    if (is_readable($indexPath)) {
        $content = file_get_contents($indexPath);
        if ($content !== false && preg_match("/'updated'\s*=>\s*'(\d{4}-\d{2}-\d{2})'/", $content, $m)) {
            return $m[1]; // artigo revisado depois de publicado
        }
        if ($content !== false && preg_match("/'date'\s*=>\s*'(\d{4}-\d{2}-\d{2})'/", $content, $m)) {
            return $m[1];
        }
        if ($content !== false && preg_match('/"date"\s*=>\s*"(\d{4}-\d{2}-\d{2})"/', $content, $m)) {
            return $m[1];
        }

        return gmdate('Y-m-d', (int) filemtime($indexPath));
    }

    return gmdate('Y-m-d');
}

/** Marcador das pastas de artigo que só redirecionam (slug trocado depois de publicar). */
const AQUAIOT_BLOG_REDIRECT_MARK = 'AQUAIOT_BLOG_REDIRECT';

function aquaiot_blog_is_redirect(string $indexPath): bool
{
    $head = @file_get_contents($indexPath, false, null, 0, 200);

    return is_string($head) && str_contains($head, AQUAIOT_BLOG_REDIRECT_MARK);
}

/**
 * Página de redirecionamento permanente (301) de um slug antigo para o novo.
 */
function aquaiot_blog_redirect_php(string $novoSlug): string
{
    $novoSlug = preg_replace('/[^a-z0-9-]/', '', $novoSlug) ?? '';

    return "<?php // " . AQUAIOT_BLOG_REDIRECT_MARK . " — endereço antigo; o artigo mudou de endereço.\n"
        . "header('Location: /blog/{$novoSlug}/', true, 301);\n"
        . "exit;\n";
}
