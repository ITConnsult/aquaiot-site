<?php
/**
 * AquaIOT — Partials (Componentes reutilizáveis)
 * Funções chamadas pelo index.php para manter o código DRY.
 */

// ── TAILWIND (CSS compilado) ────────────────────────────────────────────────
/**
 * URL estática do CSS (Apache serve o ficheiro direto — evita PHP no caminho crítico / PageSpeed).
 * O build (`npm run build:css`) grava em public_html/assets/… e copia para public/public/assets/…
 * quando o DocumentRoot for public_html/public.
 */
function tailwind_stylesheet_href(): string {
    return '/assets/css/tailwind.min.css';
}

/** Montserrat 800 (LCP do título hero) — mesmo diretório do Tailwind para deploy consistente. */
function montserrat_800_font_href(): string {
    $root = dirname(__DIR__);
    $candidates = [
        ['/assets/css/montserrat-800-latin.woff2', $root . '/assets/css/montserrat-800-latin.woff2'],
        ['/assets/css/montserrat-800-latin.woff2', $root . '/public/assets/css/montserrat-800-latin.woff2'],
        ['/assets/fonts/montserrat-800-latin.woff2', $root . '/assets/fonts/montserrat-800-latin.woff2'],
    ];
    foreach ($candidates as [$href, $path]) {
        if (is_readable($path)) {
            return $href . '?v=' . filemtime($path);
        }
    }
    return '/assets/css/montserrat-800-latin.woff2?v=1';
}

function tailwind_stylesheet_version(): string {
    $root = dirname(__DIR__);
    $paths = [
        $root . '/assets/css/tailwind.min.css',
        $root . '/public/assets/css/tailwind.min.css',
    ];
    $t = 0;
    foreach ($paths as $path) {
        if (is_readable($path)) {
            $t = max($t, filemtime($path));
        }
    }
    return $t > 0 ? (string) $t : '1';
}

// ── LANDING JS (ficheiro estático em /js/) ───────────────────────────────────
/** Minificado gerado por `npm run build:js` (esbuild); fallback para landing.js. */
function landing_js_href(): string {
    $root = dirname(__DIR__);
    if (is_readable($root . '/js/landing.min.js')) {
        return '/js/landing.min.js';
    }
    return '/js/landing.js';
}

function landing_js_version(): string {
    $root = dirname(__DIR__);
    $path = is_readable($root . '/js/landing.min.js')
        ? $root . '/js/landing.min.js'
        : $root . '/js/landing.js';
    return is_readable($path) ? (string) filemtime($path) : '1';
}

// ── ÍCONES SVG (heroicons) ───────────────────────────────────────────────────
function svg_icon(string $name, string $classes = 'w-6 h-6'): string {
    $icons = [
        'chart-bar' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>',
        'lightning-bolt' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>',
        'trending-up' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>',
        'bell' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>',
        'device-mobile' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2v-8a9 9 0 10-18 0v8a2 2 0 002 2H8z"/>',
        'switch-horizontal' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>',
        'calendar' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>',
        'document-report' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>',
        'sparkles'        => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>',
        'chart-pie'       => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/>',
        'shield-check'    => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>',
        'exclamation-circle' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',
        'download'        => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>',
        'currency-dollar' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',
        'check'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>',
        'x'      => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>',
        'chevron-down' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>',
        'mail'   => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>',
        'location' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>',
        'whatsapp' => '<path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>',
    ];
    $fill   = in_array($name, ['whatsapp']) ? 'fill="currentColor"' : 'fill="none" stroke="currentColor"';
    $path   = $icons[$name] ?? '';
    return "<svg class=\"{$classes}\" {$fill} viewBox=\"0 0 24 24\" xmlns=\"http://www.w3.org/2000/svg\">{$path}</svg>";
}

// ── LOGO ─────────────────────────────────────────────────────────────────────
function logo_asset_version(): string {
    static $ver = null;
    if ($ver !== null) {
        return $ver;
    }
    $root = dirname(__DIR__);
    $ver = '1';
    foreach (['logo.png', 'logo-48.webp', 'logo-96.webp', 'logo-112.webp'] as $file) {
        $path = $root . '/image/' . $file;
        if (is_readable($path)) {
            $ver = (string) max((int) $ver, filemtime($path));
        }
    }
    return $ver;
}

function render_logo(int $size = 40, bool $fetch_priority_high = false): string {
    $v = logo_asset_version();
    $size = max(16, min(512, $size));
    $webp = $size <= 56 ? 'logo-48' : ($size <= 80 ? 'logo-96' : 'logo-112');
    $fp = $fetch_priority_high ? ' fetchpriority="high"' : ' fetchpriority="low"';
    $loading = $fetch_priority_high ? '' : ' loading="lazy"';
    $esc = static fn (string $s): string => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
    $wq = $esc("/image/{$webp}.webp?v={$v}");
    $pq = $esc("/image/logo.png?v={$v}");
    return '<picture>'
        . "<source type=\"image/webp\" srcset=\"{$wq}\" width=\"{$size}\" height=\"{$size}\" />"
        . "<img src=\"{$pq}\" width=\"{$size}\" height=\"{$size}\" alt=\"AquaIOT\" decoding=\"async\""
        . " style=\"object-fit:contain;\"{$fp}{$loading} />"
        . '</picture>';
}

// ── SEÇÃO BADGE ──────────────────────────────────────────────────────────────
function section_badge(string $text): string {
    return "<div class=\"inline-flex items-center gap-2 px-4 py-2 rounded-full mb-4 text-xs font-semibold tracking-widest uppercase\"
         style=\"background:rgba(0,212,255,0.08);border:1px solid rgba(0,212,255,0.2);color:var(--cyan);\">
         {$text}
    </div>";
}

// ── WHATSAPP LINK ─────────────────────────────────────────────────────────────
function wa_link(?string $msg = null): string {
    $msg = $msg ?? WHATSAPP_MSG;
    return 'https://wa.me/' . WHATSAPP_NUMBER . '?text=' . $msg;
}

// ── ESTRELAS ─────────────────────────────────────────────────────────────────
function render_stars(int $count = 5): string {
    return '<span style="color:#facc15;">' . str_repeat('★', $count) . str_repeat('☆', 5 - $count) . '</span>';
}

// ── ITEM CHECK / X ────────────────────────────────────────────────────────────
function plan_item(string $text, bool $ok = true): string {
    $color = $ok ? 'var(--cyan)' : 'var(--gray)';
    $icon  = $ok ? svg_icon('check', 'w-4 h-4 flex-shrink-0') : svg_icon('x', 'w-4 h-4 flex-shrink-0');
    return "<li class=\"flex items-center gap-3 text-sm\" style=\"color:{$color};\">{$icon}<span style=\"color:" . ($ok ? 'var(--white)' : 'var(--gray)') . ";\">{$text}</span></li>";
}
