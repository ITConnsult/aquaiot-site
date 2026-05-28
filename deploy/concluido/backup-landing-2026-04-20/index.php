<?php
/**
 * AquaIOT — Landing principal (index.php)
 * Conteúdo em config.php. Stubs em public/ ou public_shtml/ apontam para este ficheiro.
 */

if (!headers_sent()) {
    header('Cache-Control: private, max-age=0, must-revalidate');
}

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/helpers.php';

// Desserializar arrays de config
$stats       = unserialize(STATS);
$clients     = unserialize(TICKER_CLIENTS);
$features    = unserialize(FEATURES);
$plans       = unserialize(PLANS);
$testimonials= unserialize(TESTIMONIALS);
$faq         = unserialize(FAQ_ITEMS);
$benefits    = unserialize(BENEFITS);
$team        = unserialize(TEAM);

// URL base para canonical / OG (homologação com mesmo código que produção)
$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
    || (isset($_SERVER['SERVER_PORT']) && (string) $_SERVER['SERVER_PORT'] === '443');
$detected_base = (!empty($_SERVER['HTTP_HOST']))
    ? (($https ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'])
    : rtrim(SITE_URL, '/');
$base_url = (defined('SITE_URL_PUBLIC') && SITE_URL_PUBLIC !== '')
    ? rtrim(SITE_URL_PUBLIC, '/')
    : $detected_base;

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
$meta_px   = defined('META_PIXEL_ID') ? preg_replace('/\D/', '', (string) META_PIXEL_ID) : '';
$privacy_url = (defined('PRIVACY_POLICY_URL') && PRIVACY_POLICY_URL !== '')
    ? PRIVACY_POLICY_URL
    : ($base_url . '/privacidade.php');

$tw_css_href = tailwind_stylesheet_href() . '?v=' . tailwind_stylesheet_version();
$gf_montserrat = 'https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400&display=swap';

$tron_fs = __DIR__ . '/image/tron.png';
$tron_ver = is_readable($tron_fs) ? (string) filemtime($tron_fs) : '1';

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

  <?php if ($gtm_id !== ''): ?>
  <!-- Google Tag Manager -->
  <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
  new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
  j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
  'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
  })(window,document,'script','dataLayer','<?= htmlspecialchars($gtm_id, ENT_QUOTES, 'UTF-8') ?>');</script>
  <!-- End Google Tag Manager -->
  <?php endif; ?>
  
  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="/favicon.ico" />
  <link rel="shortcut icon" href="/favicon.ico" />

  <!-- SEO Primary -->
  <title><?= htmlspecialchars($page_title) ?></title>
  <meta name="description" content="<?= htmlspecialchars(SITE_DESCRIPTION) ?>" />
  <meta name="keywords"    content="telemetria água condomínio, monitoramento reservatório, controle bomba d'água, IoT condomínio, nível reservatório tempo real, gestão hídrica, análise IA fatura água, inteligência artificial condomínio, AquaIOT, Santa Catarina, Florianópolis, Joinville, Blumenau, Balneário Camboriú, Itajaí, São José, Palhoça, Chapecó, Criciúma, síndico, zelador condomínio" />
  <meta name="author"      content="AquaIOT" />
  <meta name="robots"      content="index, follow" />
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

  <!-- Schema.org: Organização + Produto SaaS -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@graph": [
      {
        "@type": "Organization",
        "name": "<?= SITE_NAME ?>",
        "url": "<?= htmlspecialchars($base_url, ENT_QUOTES, 'UTF-8') ?>",
        "logo": "<?= htmlspecialchars($base_url . '/image/og-image.png', ENT_QUOTES, 'UTF-8') ?>",
        "telephone": "<?= PHONE_DISPLAY ?>",
        "email": "<?= EMAIL_CONTACT ?>",
        "address": {
          "@type": "PostalAddress",
          "addressRegion": "SC",
          "addressCountry": "BR"
        },
        "contactPoint": {
          "@type": "ContactPoint",
          "telephone": "<?= PHONE_DISPLAY ?>",
          "contactType": "sales",
          "availableLanguage": "Portuguese"
        },
        "sameAs": ["https://wa.me/<?= WHATSAPP_NUMBER ?>"]
      },
      {
        "@type": "SoftwareApplication",
        "name": <?= json_encode(SITE_NAME, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>,
        "applicationCategory": "BusinessApplication",
        "operatingSystem": "Web, iOS, Android",
        "description": <?= json_encode(SITE_DESCRIPTION, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>,
        "url": <?= json_encode($base_url, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>,
        "offers": {
          "@type": "Offer",
          "price": "0",
          "priceCurrency": "BRL",
          "description": "Sob consulta — personalizado por condomínio"
        }
      }
    ]
  }
  </script>

  <!-- Schema.org: LocalBusiness (SEO local — Santa Catarina) -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "LocalBusiness",
    "name": "<?= SITE_NAME ?>",
    "description": "Telemetria de água para condomínios em Santa Catarina. Monitoramento de reservatórios, controle de bombas e análise IA de faturas.",
    "url": "<?= htmlspecialchars($base_url, ENT_QUOTES, 'UTF-8') ?>",
    "telephone": "+<?= htmlspecialchars(WHATSAPP_NUMBER, ENT_QUOTES, 'UTF-8') ?>",
    "email": "<?= EMAIL_CONTACT ?>",
    "priceRange": "$$",
    "openingHours": "Mo-Fr 08:00-18:00",
    "areaServed": [
      {"@type": "City", "name": "Florianópolis"},
      {"@type": "City", "name": "Joinville"},
      {"@type": "City", "name": "Blumenau"},
      {"@type": "City", "name": "Balneário Camboriú"},
      {"@type": "City", "name": "Itajaí"},
      {"@type": "City", "name": "São José"},
      {"@type": "City", "name": "Palhoça"},
      {"@type": "City", "name": "Chapecó"},
      {"@type": "City", "name": "Criciúma"},
      {"@type": "State", "name": "Santa Catarina"}
    ],
    "address": {
      "@type": "PostalAddress",
      "addressRegion": "SC",
      "addressCountry": "BR"
    },
    "contactPoint": {
      "@type": "ContactPoint",
      "telephone": "+<?= htmlspecialchars(WHATSAPP_NUMBER, ENT_QUOTES, 'UTF-8') ?>",
      "contactType": "sales",
      "availableLanguage": "Portuguese",
      "contactOption": "TollFree"
    },
    "sameAs": ["https://wa.me/<?= WHATSAPP_NUMBER ?>"]
  }
  </script>

  <!-- Schema.org: AggregateRating + Reviews (rich results com estrelas) -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Product",
    "name": <?= json_encode('AquaIOT — Sistema de Telemetria Hídrica para Condomínios', JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>,
    "description": <?= json_encode(SITE_DESCRIPTION, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>,
    "brand": {"@type": "Brand", "name": <?= json_encode(SITE_NAME, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>},
    "aggregateRating": {
      "@type": "AggregateRating",
      "ratingValue": "5",
      "reviewCount": "<?= count($testimonials) ?>",
      "bestRating": "5",
      "worstRating": "1"
    },
    "review": [
      <?php foreach ($testimonials as $i => $t): ?>
      {
        "@type": "Review",
        "author": <?= json_encode(['@type' => 'Person', 'name' => (string) ($t['name'] ?? '')], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>,
        "reviewRating": {"@type": "Rating", "ratingValue": "<?= (int) ($t['stars'] ?? 5) ?>", "bestRating": "5"},
        "reviewBody": <?= json_encode(htmlspecialchars_decode(strip_tags($t['text'] ?? ''), ENT_QUOTES | ENT_HTML5), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>
      }<?= $i < count($testimonials)-1 ? ',' : '' ?>
      <?php endforeach; ?>
    ]
  }
  </script>

  <!-- Schema.org: FAQ (rich results no Google) -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "FAQPage",
    "mainEntity": [
      <?php foreach ($faq as $i => $item): ?>
      {
        "@type": "Question",
        "name": <?= json_encode(htmlspecialchars_decode(strip_tags($item['q']))) ?>,
        "acceptedAnswer": {
          "@type": "Answer",
          "text": <?= json_encode(htmlspecialchars_decode(strip_tags($item['a']))) ?>
        }
      }<?= $i < count($faq)-1 ? ',' : '' ?>
      <?php endforeach; ?>
    ]
  }
  </script>

  <!-- Fontes: não bloqueia a pintura inicial (media print → swap após load) -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="<?= htmlspecialchars($gf_montserrat, ENT_QUOTES, 'UTF-8') ?>" rel="stylesheet" media="print" onload="this.media='all'" />
  <noscript><link href="<?= htmlspecialchars($gf_montserrat, ENT_QUOTES, 'UTF-8') ?>" rel="stylesheet" /></noscript>

  <!-- Tailwind compilado (sem preload duplicado — evita trabalho extra na thread principal em alguns dispositivos) -->
  <link rel="stylesheet" href="<?= htmlspecialchars($tw_css_href, ENT_QUOTES, 'UTF-8') ?>" />

  <style>
    :root {
      --navy: #0b1a2e;
      --navy-mid: #0f2240;
      --navy-light: #163356;
      --blue: #1a5cad;
      --cyan: #00d4ff;
      --white: #f0f4ff;
      --gray: #8899bb;
    }
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; overflow-x: hidden; max-width: 100%; }
    body { font-family: 'Montserrat', sans-serif; background: var(--navy); color: var(--white); overflow-x: hidden; max-width: 100%; }
    h1, h2, h3, h4, .syne { font-family: 'Montserrat', sans-serif; }

    /* LCP (título hero): reserva altura aproximada para reduzir CLS quando a webfont entra */
    .hero-lcp-heading {
      line-height: 1.12;
      min-height: clamp(7.5rem, 22vw, 13rem);
    }

    .skip-to-main {
      position: absolute; left: -9999px; z-index: 200;
      padding: 0.75rem 1.25rem; background: var(--cyan); color: var(--navy);
      font-weight: 600; font-size: 0.875rem; text-decoration: none; border-radius: 0 0 6px 0;
    }
    .skip-to-main:focus { left: 0; top: 0; outline: 2px solid #fff; outline-offset: 2px; }

    /* Noise overlay (desligado em viewport estreita — feTurbulence custa muito GPU / “Rendering” no PSI) */
    body::before {
      content: ''; position: fixed; inset: 0;
      background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E");
      opacity: 0.035; pointer-events: none; z-index: 0;
    }
    .grid-bg {
      background-image: linear-gradient(rgba(0,212,255,0.04) 1px,transparent 1px), linear-gradient(90deg,rgba(0,212,255,0.04) 1px,transparent 1px);
      background-size: 60px 60px;
    }
    .glow-cyan { box-shadow: 0 0 40px rgba(0,212,255,0.2),0 0 80px rgba(0,212,255,0.08); }
    .text-glow  { text-shadow: 0 0 40px rgba(0,212,255,0.4); }
    .card-hover { transition: transform .3s ease, box-shadow .3s ease; }
    .card-hover:hover { transform: translateY(-6px); box-shadow: 0 20px 60px rgba(0,212,255,0.15); }

    nav { position:fixed; top:0; left:0; right:0; z-index:100; padding:1rem 0; transition:all .3s ease; }
    nav.scrolled { background:rgba(11,26,46,.95); backdrop-filter:blur(20px); border-bottom:1px solid rgba(0,212,255,.1); padding:.6rem 0; }

    .hero { min-height:100vh; position:relative; display:flex; align-items:center; overflow:hidden; width:100%; }
    .hero-orb { position:absolute; border-radius:50%; filter:blur(100px); pointer-events:none; }

    /* Mobile / tablet: menos GPU (Rendering / Style no Lighthouse) */
    @media (max-width: 1023px) {
      body::before { content: none; display: none; }
      nav.scrolled { backdrop-filter: none; background: rgba(11, 26, 46, 0.98); }
      .hero-orb { filter: blur(56px); opacity: 0.65; }
      #sticky-cta-bar { backdrop-filter: none; }
      .text-glow { text-shadow: none; }
      .hero-dash-chart-line { animation: none; stroke-dashoffset: 0; }
      .hero-toast-card, .hero-toast-card:nth-child(2) { animation: none; }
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
    .tron-neon { animation: tronNeon 3.5s ease-in-out infinite; }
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

    .reveal { opacity:0; transform:translateY(40px); transition:opacity .7s ease,transform .7s ease; }
    .reveal.visible { opacity:1; transform:translateY(0); }
    .reveal-left { opacity:0; transform:translateX(-40px); transition:opacity .7s ease,transform .7s ease; }
    .reveal-left.visible { opacity:1; transform:translateX(0); }
    .reveal-right { opacity:0; transform:translateX(40px); transition:opacity .7s ease,transform .7s ease; }
    .reveal-right.visible { opacity:1; transform:translateX(0); }

    .plan-featured { background:linear-gradient(135deg,rgba(0,212,255,.1),rgba(26,92,173,.2)); border:1px solid rgba(0,212,255,.3); }
    @media (min-width: 768px) { .plan-featured { transform:scale(1.05); } }
    .section-divider { height:1px; background:linear-gradient(90deg,transparent,rgba(0,212,255,.3),transparent); }
    #mobile-menu { display:none; }
    #mobile-menu.open { display:block; }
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

<?php include __DIR__ . '/includes/landing_faq.php'; ?>

<?php include __DIR__ . '/includes/landing_cta_final.php'; ?>


</main>

<?php include __DIR__ . '/includes/landing_footer.php'; ?>

<?php include __DIR__ . '/includes/landing_scripts.php'; ?>


</body>
</html>
