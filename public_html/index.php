<?php
/**
 * AquaIOT — Landing principal (index.php)
 * Conteúdo em config.php. Stubs em public/ ou public_shtml/ apontam para este ficheiro.
 */

if (!headers_sent()) {
    header('Cache-Control: private, max-age=0, must-revalidate');
}

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/site_base_url.php';
require_once __DIR__ . '/includes/helpers.php';

aquaiot_send_staging_seo_headers();

// Desserializar arrays de config
$stats       = unserialize(STATS);
$clients     = unserialize(TICKER_CLIENTS);
$features    = unserialize(FEATURES);
$plans       = unserialize(PLANS);
$testimonials= unserialize(TESTIMONIALS);
$faq         = unserialize(FAQ_ITEMS);
$benefits    = unserialize(BENEFITS);
$team        = unserialize(TEAM);

// URL base para canonical / OG (homolog usa sempre aquaiot.com.br)
$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
    || (isset($_SERVER['SERVER_PORT']) && (string) $_SERVER['SERVER_PORT'] === '443');
$base_url = aquaiot_site_canonical_base_url();
$seo_robots = aquaiot_seo_robots_content();

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $https,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}
if (empty($_SESSION['contact_csrf'])) {
    $_SESSION['contact_csrf'] = bin2hex(random_bytes(32));
}
$contact_csrf = (string)$_SESSION['contact_csrf'];

$gtm_id    = defined('GTM_CONTAINER_ID') ? trim((string) GTM_CONTAINER_ID) : '';
$ga4_id    = defined('GA4_MEASUREMENT_ID') ? trim((string) GA4_MEASUREMENT_ID) : '';
// GA4 direto + GTM com a mesma propriedade = gtag.js duplicado (TBT alto no PageSpeed).
if ($gtm_id !== '' && $ga4_id !== '') {
    $ga4_id = '';
}
$meta_px   = defined('META_PIXEL_ID') ? preg_replace('/\D/', '', (string) META_PIXEL_ID) : '';
$privacy_url = (defined('PRIVACY_POLICY_URL') && PRIVACY_POLICY_URL !== '')
    ? PRIVACY_POLICY_URL
    : ($base_url . '/privacidade.php');

$tw_css_href = tailwind_stylesheet_href() . '?v=' . tailwind_stylesheet_version();
$gf_montserrat = 'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap';
$font_800_href = montserrat_800_font_href();

$tron_ver = '1';
foreach (glob(__DIR__ . '/image/tron*.{png,webp}', GLOB_BRACE) ?: [] as $tron_fs) {
    if (is_readable($tron_fs)) {
        $tron_ver = (string) max((int) $tron_ver, filemtime($tron_fs));
    }
}

// SEO Meta dinâmica
$page_title = SITE_NAME . ' — ' . SITE_TAGLINE;
$canonical  = $base_url . '/';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <!-- aquaiot-landing-rev: dashboard-hero-20260411 -->
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <!-- Consent Mode v2 (Google) — default antes de qualquer tag Google; restaura escolha salva -->
  <script>
  (function () {
    window.dataLayer = window.dataLayer || [];
    function gtag() { dataLayer.push(arguments); }
    window.gtag = window.gtag || gtag;
    gtag('consent', 'default', {
      ad_storage: 'denied',
      ad_user_data: 'denied',
      ad_personalization: 'denied',
      analytics_storage: 'denied',
      functionality_storage: 'granted',
      security_storage: 'granted',
      wait_for_update: 500
    });
    try {
      if (localStorage.getItem('aquaiot_cookie_pref') === 'all') {
        gtag('consent', 'update', {
          ad_storage: 'granted',
          ad_user_data: 'granted',
          ad_personalization: 'granted',
          analytics_storage: 'granted'
        });
      }
    } catch (e) {}
  })();
  </script>

  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="/favicon.ico" />
  <link rel="shortcut icon" href="/favicon.ico" />

  <!-- SEO Primary -->
  <title><?= htmlspecialchars($page_title) ?></title>
  <meta name="description" content="<?= htmlspecialchars(SITE_DESCRIPTION) ?>" />
  <meta name="keywords"    content="telemetria água condomínio, monitoramento reservatório, controle bomba d'água, IoT condomínio, nível reservatório tempo real, gestão hídrica, análise IA fatura água, inteligência artificial condomínio, AquaIOT, Santa Catarina, Florianópolis, Joinville, Blumenau, Balneário Camboriú, Itajaí, São José, Palhoça, Chapecó, Criciúma, síndico, zelador condomínio" />
  <meta name="author"      content="AquaIOT" />
  <meta name="robots"      content="<?= htmlspecialchars($seo_robots, ENT_QUOTES, 'UTF-8') ?>" />
  <meta name="theme-color" content="#0b1a2e" />
  <link rel="canonical"    href="<?= htmlspecialchars($canonical) ?>" />

  <!-- Open Graph / WhatsApp / Facebook -->
  <meta property="og:type"        content="website" />
  <meta property="og:locale"      content="pt_BR" />
  <meta property="og:site_name"   content="<?= SITE_NAME ?>" />
  <meta property="og:url"         content="<?= htmlspecialchars($canonical) ?>" />
  <meta property="og:title"       content="<?= htmlspecialchars($page_title) ?>" />
  <meta property="og:description" content="<?= htmlspecialchars(SITE_DESCRIPTION) ?>" />
  <meta property="og:image"       content="<?= htmlspecialchars($base_url . '/image/og-image.png', ENT_QUOTES, 'UTF-8') ?>" />
  <meta property="og:image:width"  content="1200" />
  <meta property="og:image:height" content="630" />
  <meta property="og:image:alt"   content="AquaIOT — Telemetria de Água para Condomínios" />

  <!-- Twitter Card -->
  <meta name="twitter:card"        content="summary_large_image" />
  <meta name="twitter:title"       content="<?= htmlspecialchars($page_title) ?>" />
  <meta name="twitter:description" content="<?= htmlspecialchars(SITE_DESCRIPTION) ?>" />
  <meta name="twitter:image"       content="<?= htmlspecialchars($base_url . '/image/og-image.png', ENT_QUOTES, 'UTF-8') ?>" />

  <?php if ($ga4_id !== ''): ?>
  <link rel="preconnect" href="https://www.googletagmanager.com" crossorigin />
  <!-- Google tag (gtag.js) — GA4 (respeita Consent Mode definido acima) -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=<?= htmlspecialchars($ga4_id, ENT_QUOTES, 'UTF-8') ?>"></script>
  <script>
    gtag('js', new Date());
    gtag('config', '<?= htmlspecialchars($ga4_id, ENT_QUOTES, 'UTF-8') ?>', { send_page_view: true });
  </script>
  <?php endif; ?>
  <?php if ($meta_px !== ''): ?>
  <link rel="preconnect" href="https://connect.facebook.net" crossorigin />
  <?php endif; ?>

  <!-- LCP mobile: Montserrat 800 local (título hero) -->
  <link rel="preload" href="<?= htmlspecialchars($font_800_href, ENT_QUOTES, 'UTF-8') ?>" as="font" type="font/woff2" crossorigin />
  <!-- Demais pesos: Google Fonts sem bloquear pintura -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="<?= htmlspecialchars($gf_montserrat, ENT_QUOTES, 'UTF-8') ?>" rel="stylesheet" media="print" onload="this.media='all'" />
  <noscript><link href="<?= htmlspecialchars($gf_montserrat, ENT_QUOTES, 'UTF-8') ?>" rel="stylesheet" /></noscript>

  <link rel="preload" href="<?= htmlspecialchars($tw_css_href, ENT_QUOTES, 'UTF-8') ?>" as="style" />
  <link rel="stylesheet" href="<?= htmlspecialchars($tw_css_href, ENT_QUOTES, 'UTF-8') ?>" />

  <style>
    @font-face {
      font-family: 'Montserrat';
      font-style: normal;
      font-weight: 800;
      font-display: swap;
      src: url('<?= htmlspecialchars($font_800_href, ENT_QUOTES, 'UTF-8') ?>') format('woff2');
      unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
    }
    :root {
      --navy: #0b1a2e;
      --navy-mid: #0f2240;
      --navy-light: #163356;
      --blue: #1a5cad;
      --cyan: #00d4ff;
      --white: #f0f4ff;
      /* Contraste AA (≥4.5:1) sobre --navy #0b1a2e */
      --gray: #a3b5d4;
      --gray-muted: #94a8c9;
      --gray-dim: #8499bd;
    }
    .text-gray-400 { color: var(--gray) !important; }
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; overflow-x: hidden; max-width: 100%; }
    body { font-family: 'Montserrat', system-ui, -apple-system, 'Segoe UI', sans-serif; background: var(--navy); color: var(--white); overflow-x: hidden; max-width: 100%; }
    h1, h2, h3, h4, .syne { font-family: 'Montserrat', system-ui, -apple-system, 'Segoe UI', sans-serif; }

    /* LCP (título hero): reserva altura + peso 800 local */
    .hero-lcp-heading {
      font-weight: 800;
      line-height: 1.12;
      min-height: clamp(7.5rem, 22vw, 13rem);
    }

    .skip-to-main {
      position: absolute; left: -9999px; z-index: 200;
      padding: 0.75rem 1.25rem; background: var(--cyan); color: var(--navy);
      font-weight: 600; font-size: 0.875rem; text-decoration: none; border-radius: 0 0 6px 0;
    }
    .skip-to-main:focus { left: 0; top: 0; outline: 2px solid #fff; outline-offset: 2px; }

    /* Textura leve (sem feTurbulence — custo alto de GPU / “Rendering” no Lighthouse) */
    body::before {
      content: ''; position: fixed; inset: 0; pointer-events: none; z-index: 0;
      opacity: 0.04;
      background-image: radial-gradient(circle at 1px 1px, rgba(0,212,255,0.15) 1px, transparent 0);
      background-size: 24px 24px;
    }
    .grid-bg {
      background-image: linear-gradient(rgba(0,212,255,0.04) 1px,transparent 1px), linear-gradient(90deg,rgba(0,212,255,0.04) 1px,transparent 1px);
      background-size: 60px 60px;
    }
    .glow-cyan { box-shadow: 0 0 40px rgba(0,212,255,0.2),0 0 80px rgba(0,212,255,0.08); }
    .text-glow  { text-shadow: 0 0 40px rgba(0,212,255,0.4); }
    .card-hover { transition: transform .3s ease, box-shadow .3s ease; }
    .card-hover:hover { transform: translateY(-6px); box-shadow: 0 20px 60px rgba(0,212,255,0.15); }

    nav { position:fixed; top:0; left:0; right:0; z-index:100; padding:.75rem 0; transition:all .3s ease; }
    nav.scrolled { background:rgba(11,26,46,.95); backdrop-filter:blur(20px); border-bottom:1px solid rgba(0,212,255,.1); padding:.5rem 0; }
    .navbar-row { display:flex; align-items:center; gap:1rem; min-height:3.5rem; }
    .navbar-brand { display:flex; align-items:center; gap:.75rem; flex-shrink:0; text-decoration:none; min-width:0; }
    .navbar-brand .syne { font-size:1.125rem; white-space:nowrap; }
    .navbar-links {
      display:none; flex:1; align-items:center; justify-content:center;
      gap:clamp(.75rem, 2vw, 1.75rem); min-width:0; padding:0 .5rem;
    }
    .navbar-link {
      font-size:.8125rem; font-weight:500; color:#c8d4e8; text-decoration:none;
      white-space:nowrap; transition:color .2s ease;
    }
    .navbar-link:hover { color:var(--cyan); }
    .navbar-link--highlight { color:var(--cyan); font-weight:600; }
    .navbar-actions { display:none; align-items:center; gap:.5rem; flex-shrink:0; }
    .navbar-btn-portal {
      display:inline-flex; align-items:center; padding:.5rem 1rem; border-radius:9999px;
      font-size:.8125rem; font-weight:500; text-decoration:none; white-space:nowrap;
      border:1px solid rgba(0,212,255,.25); color:var(--cyan);
    }
    .navbar-btn-cta {
      display:inline-flex; align-items:center; gap:.4rem; padding:.55rem 1.1rem;
      border-radius:9999px; font-size:.8125rem; font-weight:600; text-decoration:none;
      white-space:nowrap; color:#fff;
      background:linear-gradient(135deg,#00d4ff,#1a5cad);
      box-shadow:0 0 20px rgba(0,212,255,.25);
    }
    .navbar-menu-btn { display:flex; margin-left:auto; padding:.25rem; background:transparent; border:0; color:#fff; cursor:pointer; }
    @media (min-width: 1024px) {
      .navbar-links { display:flex; }
      .navbar-actions { display:flex; }
      .navbar-menu-btn { display:none; }
    }
    @media (min-width: 1280px) {
      .navbar-link { font-size:.875rem; }
      .navbar-brand .syne { font-size:1.25rem; }
    }

    .hero { min-height:100vh; position:relative; display:flex; align-items:center; overflow:hidden; width:100%; }
    .hero-orb { position:absolute; border-radius:50%; filter:blur(100px); pointer-events:none; }

    @media (prefers-reduced-motion: reduce) {
      .reveal, .reveal-left, .reveal-right {
        opacity: 1 !important; transform: none !important; transition: none !important;
      }
      .hero-dash-chart-line, .hero-toast-card, .hero-toast-card:nth-child(2),
      .ticker-track, .wave-path, .float, .float-delay, .float-delay2,
      .blink, .blink-2, .pulse-ring::after { animation: none !important; }
    }

    /* Mobile / tablet: menos GPU + menos trabalho no primeiro paint */
    @media (max-width: 1023px) {
      body::before { display: none; }
      nav.scrolled { backdrop-filter: none; background: rgba(11, 26, 46, 0.98); }
      .hero-orb { filter: blur(56px); opacity: 0.65; }
      #sticky-cta-bar { backdrop-filter: none; }
      .text-glow { text-shadow: none; }
      .hero-dash-chart-line { animation: none; stroke-dashoffset: 0; }
      .hero-toast-card, .hero-toast-card:nth-child(2) { animation: none; }
      .hero-toast-row,
      .hero-dash-chart-block,
      .hero-bomba-grid { display: none; }
      .hero-dash-preview {
        content-visibility: auto;
        contain-intrinsic-size: auto 360px;
      }
      .hero { min-height: auto; }
      body.lgpd-banner-pending {
        padding-bottom: calc(6.5rem + env(safe-area-inset-bottom, 0px));
      }
      #cookie-consent { bottom: calc(0.5rem + env(safe-area-inset-bottom, 0px)); }
    }

    @keyframes wave     { 0%{transform:translateX(0)} 100%{transform:translateX(-50%)} }
    @keyframes fillUp   { from{height:20%} to{height:72%} }
    @keyframes floatBadge { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-10px)} }
    @keyframes blinkDot { 0%,100%{opacity:1} 50%{opacity:.2} }
    @keyframes ticker   { 0%{transform:translateX(0)} 100%{transform:translateX(-50%)} }
    @keyframes tronNeon {
      0%,100% { filter: drop-shadow(0 0 4px rgba(0,212,255,.2)) drop-shadow(0 0 10px rgba(0,212,255,.1)); }
      50%     { filter: drop-shadow(0 0 8px rgba(0,212,255,.45)) drop-shadow(0 0 20px rgba(0,212,255,.2)); }
    }
    .tron-neon img { animation: tronNeon 3.5s ease-in-out infinite; }
    @keyframes pulseRing { 0%{transform:scale(.8);opacity:.8} 100%{transform:scale(2);opacity:0} }
    @keyframes reveal   { from{opacity:0;transform:translateY(30px)} to{opacity:1;transform:translateY(0)} }

    .water-fill  { animation: fillUp 2.5s cubic-bezier(.4,0,.2,1) forwards .5s; }
    .wave-path   { animation: wave 3s linear infinite; }
    .float       { animation: floatBadge 4s ease-in-out infinite; }
    .float-delay { animation: floatBadge 4s ease-in-out infinite 1s; }
    .float-delay2{ animation: floatBadge 4s ease-in-out infinite 2s; }
    .blink       { animation: blinkDot 1.5s ease infinite; }
    .blink-2     { animation: blinkDot 1.5s ease infinite .5s; }
    .ticker-track{ animation: ticker 30s linear infinite; }

    .pulse-ring::after {
      content:''; position:absolute; inset:0; border-radius:50%;
      border:2px solid var(--cyan); animation:pulseRing 2s ease-out infinite;
    }

    .reveal { opacity:0; transform:translateY(16px); transition:opacity .55s ease,transform .55s ease; }
    .reveal.visible { opacity:1; transform:translateY(0); }
    .reveal-left { opacity:0; transform:translateX(-16px); transition:opacity .55s ease,transform .55s ease; }
    .reveal-left.visible { opacity:1; transform:translateX(0); }
    .reveal-right { opacity:0; transform:translateX(16px); transition:opacity .55s ease,transform .55s ease; }
    .reveal-right.visible { opacity:1; transform:translateX(0); }

    /* ── Planos: individualização (largo) + kits (3 colunas) ── */
    .plans-kits-heading { font-size:1.125rem; color:var(--gray); letter-spacing:.02em; }
    .plans-kits-grid {
      display:grid; gap:1.25rem; grid-template-columns:1fr; align-items:stretch;
    }
    @media (min-width: 768px) {
      .plans-kits-grid { grid-template-columns:repeat(3, 1fr); gap:1.5rem; }
    }
    .plan-card {
      position:relative; display:flex; flex-direction:column;
      padding:1.75rem 1.5rem; border-radius:1rem;
      background:var(--navy-mid); border:1px solid rgba(0,212,255,.15);
      min-height:100%;
    }
    .plan-card--featured {
      background:linear-gradient(135deg,rgba(0,212,255,.1),rgba(26,92,173,.18));
      border-color:rgba(0,212,255,.35);
      box-shadow:0 12px 40px rgba(0,212,255,.12);
    }
    @media (min-width: 768px) {
      .plan-card--featured { box-shadow:0 16px 48px rgba(0,212,255,.18); }
    }
    .plan-card--indiv {
      padding:0; border:1px solid rgba(34,197,94,.35);
      background:linear-gradient(135deg,rgba(34,197,94,.07),rgba(0,212,255,.06));
      box-shadow:0 16px 48px rgba(0,0,0,.25);
    }
    .plan-card--indiv__inner {
      display:grid; gap:2rem; padding:1.75rem 1.5rem;
    }
    @media (min-width: 900px) {
      .plan-card--indiv__inner {
        grid-template-columns:minmax(240px, 320px) 1fr;
        align-items:start; padding:2rem 2.25rem; gap:2.5rem;
      }
    }
    .plan-card--indiv__title { font-size:clamp(1.5rem, 3vw, 2rem); margin:.75rem 0 .35rem; }
    .plan-card--indiv__desc { font-size:.9rem; color:var(--gray); line-height:1.5; margin-bottom:1rem; }
    .plan-card--indiv__footnote { font-size:.75rem; color:var(--gray-muted); margin-top:1rem; line-height:1.45; }
    .plan-features-label {
      font-size:.7rem; font-weight:700; text-transform:uppercase; letter-spacing:.12em;
      color:var(--cyan); margin-bottom:.75rem;
    }
    .plan-features-grid {
      list-style:none; display:grid; gap:.5rem;
      grid-template-columns:1fr;
    }
    @media (min-width: 600px) {
      .plan-features-grid { grid-template-columns:repeat(2, 1fr); column-gap:1rem; }
    }
    .plan-features-grid li { margin:0; }
    .plan-badge {
      display:inline-block; font-size:.65rem; font-weight:600;
      text-transform:uppercase; letter-spacing:.08em;
      padding:.25rem .65rem; border-radius:9999px;
      background:rgba(136,153,187,.12); color:var(--gray);
    }
    .plan-badge--new { background:rgba(34,197,94,.15); color:#4ade80; }
    .plan-popular-pill {
      position:absolute; top:-.65rem; left:50%; transform:translateX(-50%);
      z-index:2; white-space:nowrap; font-size:.65rem; font-weight:700;
      padding:.3rem .85rem; border-radius:9999px; color:#fff;
      background:linear-gradient(135deg,#00d4ff,#1a5cad);
    }
    .plan-champion-corner {
      position:absolute; top:0; right:0; width:96px; height:96px;
      overflow:hidden; border-radius:0 1rem 0 0; pointer-events:none;
    }
    .plan-champion-corner span {
      position:absolute; top:20px; right:-28px; transform:rotate(45deg);
      background:linear-gradient(135deg,#f59e0b,#d97706); color:#1a1000;
      font-size:.48rem; font-weight:900; letter-spacing:.06em;
      padding:.2rem 2.4rem; white-space:nowrap;
    }
    .plan-card__title { font-size:1.35rem; margin:.65rem 0 .25rem; line-height:1.2; }
    .plan-card__desc { font-size:.8rem; color:var(--gray); line-height:1.4; }
    .plan-price { font-size:1.75rem; line-height:1.1; }
    .plan-price--cyan { color:var(--cyan); }
    .plan-price-unit { font-size:.8rem; color:var(--gray); }
    .plan-note { font-size:.78rem; color:var(--gray); margin-top:.35rem; line-height:1.4; }
    .plan-card__divider { margin:1rem 0; }
    .plan-items { list-style:none; margin:0 0 .5rem; padding:0; }
    .plan-items--no { opacity:.85; margin-bottom:.75rem; }
    .plan-items li { margin-bottom:.35rem; }
    .plan-items-more { list-style:none; }
    .plan-cta {
      display:block; text-align:center; margin-top:auto;
      padding:.75rem 1rem; border-radius:.75rem;
      font-size:.8125rem; font-weight:600; text-decoration:none;
      transition:opacity .2s ease, transform .2s ease;
    }
    .plan-cta:hover { opacity:.92; transform:translateY(-1px); }
    .plan-cta--outline { border:1px solid rgba(0,212,255,.3); color:var(--cyan); }
    .plan-cta--solid { color:#fff; }
    .plan-cta--green {
      background:linear-gradient(135deg,#22c55e,#1a5cad) !important;
      color:#fff !important; box-shadow:0 8px 24px rgba(34,197,94,.25);
      max-width:280px;
    }
    .section-divider { height:1px; background:linear-gradient(90deg,transparent,rgba(0,212,255,.3),transparent); }
    #mobile-menu { display:none; border-top:1px solid rgba(0,212,255,.12); }
    #mobile-menu.open { display:block; }
    .navbar-brand > div:first-child { width:2.75rem; height:2.75rem; flex-shrink:0; }
    @media (min-width: 1024px) {
      .navbar-brand > div:first-child { width:3.5rem; height:3.5rem; }
    }
    ::-webkit-scrollbar { width:6px; }
    ::-webkit-scrollbar-track { background:var(--navy); }
    ::-webkit-scrollbar-thumb { background:var(--blue); border-radius:3px; }

    /* ── Contact Form ── */
    .form-input {
      width:100%; padding:.75rem 1rem; border-radius:.75rem;
      background:rgba(0,212,255,.05); border:1px solid rgba(0,212,255,.15);
      color:var(--white); font-family:'Montserrat',sans-serif; font-size:.9rem;
      transition:border-color .2s ease, box-shadow .2s ease;
      outline:none;
    }
    .form-input:focus  { border-color:rgba(0,212,255,.5); box-shadow:0 0 0 3px rgba(0,212,255,.1); }
    .form-input::placeholder { color:rgba(136,153,187,.6); }
    .form-label { display:block; font-size:.8rem; font-weight:600; margin-bottom:.4rem; color:var(--gray); text-transform:uppercase; letter-spacing:.05em; }
    select.form-input option { background:#0f2240; color:var(--white); }

    .btn-primary {
      display:inline-flex; align-items:center; justify-content:center; gap:.5rem;
      padding:.9rem 2rem; border-radius:9999px; font-weight:700; font-size:.95rem;
      background:linear-gradient(135deg,#00d4ff,#1a5cad); color:#fff;
      box-shadow:0 8px 30px rgba(0,212,255,.35); cursor:pointer;
      transition:transform .2s ease, box-shadow .2s ease; border:none;
    }
    .btn-primary:hover { transform:scale(1.04); box-shadow:0 12px 40px rgba(0,212,255,.45); }
    .btn-primary:disabled { opacity:.6; cursor:not-allowed; transform:none; }
    .btn-outline {
      display:inline-flex; align-items:center; justify-content:center; gap:.5rem;
      padding:.9rem 2rem; border-radius:9999px; font-weight:700; font-size:.95rem;
      border:1px solid rgba(0,212,255,.3); color:var(--cyan); background:transparent;
      cursor:pointer; transition:background .2s ease; text-decoration:none;
    }
    .btn-outline:hover { background:rgba(255,255,255,.05); }

    #form-feedback { display:none; padding:.75rem 1rem; border-radius:.75rem; font-size:.9rem; font-weight:500; }
    #form-feedback.success { background:rgba(34,197,94,.1); border:1px solid rgba(34,197,94,.3); color:#4ade80; display:block; }
    #form-feedback.error   { background:rgba(239,68,68,.1);  border:1px solid rgba(239,68,68,.3);  color:#f87171; display:block; }

    /* ROI cards micro-elevação */
    .roi-card { transition: transform .2s ease, box-shadow .2s ease; }
    .roi-card:hover { transform: translateY(-4px); box-shadow: 0 12px 32px rgba(239,68,68,.12); }

    /* Trust strip badges */
    .trust-badge { transition: color .2s ease; }
    .trust-badge:hover { color: #e2e8f0 !important; }

    /* Glow pulsante no badge NOVO */
    @keyframes badge-glow {
      0%, 100% { box-shadow: 0 0 0 rgba(0,212,255,0); }
      50%       { box-shadow: 0 0 12px rgba(0,212,255,.4); }
    }
    .badge-glow { animation: badge-glow 2.5s ease-in-out infinite; }

    /* Hero — preview estilo dashboard */
    .hero-dash-body { font-size: 11px; }
    .hero-dash-kpi {
      border-radius: 10px; padding: 8px 10px;
      background: rgba(0,212,255,.06); border: 1px solid rgba(0,212,255,.12);
    }
    .hero-dash-kpi strong { display: block; font-size: 13px; letter-spacing: -0.02em; }
    .hero-dash-bar-track {
      height: 6px; border-radius: 999px; overflow: hidden;
      background: rgba(255,255,255,.08); margin-top: 6px;
    }
    .hero-dash-bar-fill {
      height: 100%; border-radius: 999px;
      background: linear-gradient(90deg, #00d4ff, #1a5cad);
      transition: width 1.2s ease-out;
    }
    @keyframes hero-dash-chart {
      from { stroke-dashoffset: 120; }
      to { stroke-dashoffset: 0; }
    }
    .hero-dash-chart-line {
      stroke-dasharray: 120; stroke-dashoffset: 120;
      animation: hero-dash-chart 2s ease-out 0.4s forwards;
    }

    .hero-toast-row {
      display: flex; flex-wrap: wrap; justify-content: center; gap: 0.65rem;
      margin-top: 0.85rem; width: 100%; max-width: 36rem; padding: 0 0.25rem;
    }
    .hero-toast-card {
      display: flex; align-items: center; gap: 0.5rem;
      padding: 0.5rem 0.75rem; border-radius: 0.75rem;
      background: rgba(11,26,46,.92); border: 1px solid rgba(0,212,255,.28);
      box-shadow: 0 8px 24px rgba(0,0,0,.35);
      animation: hero-toast-float 5s ease-in-out infinite;
    }
    .hero-toast-card:nth-child(2) { animation-delay: 0.8s; }
    @keyframes hero-toast-float {
      0%, 100% { transform: translateY(0); }
      50%      { transform: translateY(-4px); }
    }
    .hero-bomba-grid {
      display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 6px;
    }
    .hero-bomba-tile {
      display: flex; flex-direction: column; align-items: center; text-align: center;
      gap: 2px; padding: 6px 4px; border-radius: 8px;
      background: rgba(0,212,255,.04); border: 1px solid rgba(0,212,255,.1);
    }
    .hero-bomba-tile.on {
      border-color: rgba(34,197,94,.28);
      box-shadow: inset 3px 0 0 #22c55e;
      background: rgba(34,197,94,.04);
    }
    .hero-bomba-tile.fail {
      border-color: rgba(248,113,113,.35);
      box-shadow: inset 3px 0 0 #f87171;
    }

    /* Barra de progresso de leitura */
    #scroll-progress {
      position: fixed; top: 0; left: 0; height: 3px; width: 0%; z-index: 200;
      background: linear-gradient(90deg, var(--cyan), var(--blue));
      box-shadow: 0 0 12px rgba(0,212,255,.5);
      pointer-events: none; transition: width 0.08s ease-out;
    }

    /* CTA fixa (mobile + tablet) — conversão */
    #sticky-cta-bar {
      position: fixed; bottom: 0; left: 0; right: 0; z-index: 45;
      padding: 0.65rem 1rem calc(0.65rem + env(safe-area-inset-bottom, 0px));
      background: linear-gradient(180deg, rgba(11,26,46,.92), rgba(11,26,46,.98));
      border-top: 1px solid rgba(0,212,255,.2);
      backdrop-filter: blur(16px);
      opacity: 0;
      visibility: hidden;
      pointer-events: none;
      transition: opacity 0.3s ease, visibility 0.3s ease;
      box-shadow: 0 -8px 32px rgba(0,0,0,.35);
    }
    #sticky-cta-bar.visible {
      opacity: 1;
      visibility: visible;
      pointer-events: auto;
    }
    @media (min-width: 1024px) {
      #sticky-cta-bar { display: none; }
    }

    /* LGPD — banner cookies */
    /* Cookies: só opacidade — translate gerava CLS no PageSpeed */
    #cookie-consent {
      position: fixed; bottom: 0; left: 0; right: 0; z-index: 60;
      max-width: 42rem; margin: 0 auto 1rem; padding: 0 1rem;
      opacity: 0;
      visibility: hidden;
      pointer-events: none;
      transition: opacity 0.35s ease, visibility 0.35s ease;
    }
    #cookie-consent.visible {
      opacity: 1;
      visibility: visible;
      pointer-events: auto;
    }
    #cookie-consent .cookie-inner {
      border-radius: 1rem; padding: 1rem 1.15rem;
      background: rgba(15,34,64,.98); border: 1px solid rgba(0,212,255,.2);
      box-shadow: 0 12px 40px rgba(0,0,0,.45);
    }
  </style>
</head>
<body data-wa="<?= htmlspecialchars(WHATSAPP_NUMBER, ENT_QUOTES, 'UTF-8') ?>"
      data-contact-csrf="<?= htmlspecialchars($contact_csrf, ENT_QUOTES, 'UTF-8') ?>"
      data-meta-pixel="<?= $meta_px !== '' ? htmlspecialchars($meta_px, ENT_QUOTES, 'UTF-8') : '' ?>">
<a class="skip-to-main" href="#conteudo-principal">Pular para o conteúdo principal</a>
<div id="scroll-progress" role="progressbar" aria-hidden="true" aria-valuemin="0" aria-valuemax="100"></div>

<?php if ($gtm_id !== ''): ?>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=<?= htmlspecialchars($gtm_id, ENT_QUOTES, 'UTF-8') ?>"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
<?php endif; ?>

<?php include __DIR__ . '/includes/landing_nav_hero.php'; ?>

<?php include __DIR__ . '/includes/landing_ticker.php'; ?>

<?php include __DIR__ . '/includes/landing_individualizacao.php'; ?>

<?php include __DIR__ . '/includes/landing_solucao.php'; ?>

<?php include __DIR__ . '/includes/landing_ia.php'; ?>

<?php include __DIR__ . '/includes/landing_como_funciona.php'; ?>

<?php include __DIR__ . '/includes/landing_planos.php'; ?>


<?php include __DIR__ . '/includes/landing_roi.php'; ?>

<?php include __DIR__ . '/includes/landing_beneficios.php'; ?>

<?php include __DIR__ . '/includes/landing_depoimentos.php'; ?>


<?php include __DIR__ . '/includes/landing_contato.php'; ?>

<?php include __DIR__ . '/includes/landing_sobre.php'; ?>

<?php include __DIR__ . '/includes/landing_seguranca.php'; ?>

<?php include __DIR__ . '/includes/landing_blog.php'; ?>

<?php include __DIR__ . '/includes/landing_faq.php'; ?>

<?php include __DIR__ . '/includes/landing_cta_final.php'; ?>


</main>

<?php include __DIR__ . '/includes/landing_footer.php'; ?>

<?php include __DIR__ . '/includes/landing_schema_ld.php'; ?>

<?php include __DIR__ . '/includes/landing_scripts.php'; ?>


</body>
</html>
