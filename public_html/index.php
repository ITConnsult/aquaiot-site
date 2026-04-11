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
        "name": "<?= SITE_NAME ?>",
        "applicationCategory": "BusinessApplication",
        "operatingSystem": "Web, iOS, Android",
        "description": "<?= SITE_DESCRIPTION ?>",
        "url": "<?= htmlspecialchars($base_url, ENT_QUOTES, 'UTF-8') ?>",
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
    "name": "AquaIOT — Sistema de Telemetria Hídrica para Condomínios",
    "description": "<?= htmlspecialchars(SITE_DESCRIPTION) ?>",
    "brand": {"@type": "Brand", "name": "AquaIOT"},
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
        "author": {"@type": "Person", "name": "<?= htmlspecialchars($t['name']) ?>"},
        "reviewRating": {"@type": "Rating", "ratingValue": "<?= $t['stars'] ?>", "bestRating": "5"},
        "reviewBody": <?= json_encode(htmlspecialchars_decode(strip_tags($t['text']))) ?>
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
      data-meta-pixel="<?= $meta_px !== '' ? htmlspecialchars($meta_px, ENT_QUOTES, 'UTF-8') : '' ?>">
<a class="skip-to-main" href="#conteudo-principal">Pular para o conteúdo principal</a>
<div id="scroll-progress" role="progressbar" aria-hidden="true" aria-valuemin="0" aria-valuemax="100"></div>

<?php if ($gtm_id !== ''): ?>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=<?= htmlspecialchars($gtm_id, ENT_QUOTES, 'UTF-8') ?>"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
<?php endif; ?>

<!-- ══════════════════════ NAVBAR ══════════════════════ -->
<nav id="navbar" role="navigation" aria-label="Menu principal">
  <div class="max-w-7xl mx-auto px-6 flex items-center justify-between">
    <a href="#hero" class="flex items-center gap-3 group" aria-label="<?= SITE_NAME ?> — Início">
      <div class="w-14 h-14"><?= render_logo(56, true) ?></div>
      <span class="syne font-bold text-xl tracking-wide">AQUA<span style="color:var(--cyan)">IOT</span></span>
    </a>

    <div class="hidden md:flex items-center gap-8">
      <?php foreach ([
        '#solucao'   => 'Solução',
        '#planos'    => 'Planos',
        '#beneficios'=> 'Benefícios',
        '#contato'   => 'Contato',
        '#sobre'     => 'Sobre',
        '#faq'       => 'FAQ',
      ] as $href => $label): ?>
        <a href="<?= $href ?>" class="text-sm font-medium text-gray-300 hover:text-cyan-400 transition-colors"><?= $label ?></a>
      <?php endforeach; ?>
      <a href="#ia" class="text-sm font-semibold transition-colors" style="color:var(--cyan);">✦ IA</a>
      <a href="/blog/" class="text-sm font-medium text-gray-300 hover:text-cyan-400 transition-colors">Blog</a>
      <a href="<?= htmlspecialchars($privacy_url, ENT_QUOTES, 'UTF-8') ?>" class="text-sm font-medium text-gray-300 hover:text-cyan-400 transition-colors">Privacidade</a>
    </div>

    <a href="/aquaiot-v2/login.php"
       class="hidden md:flex items-center gap-2 px-4 py-2 rounded-full text-sm font-medium"
       style="border:1px solid rgba(0,212,255,.25);color:var(--cyan);">
      Acessar Portal
    </a>
    <a href="<?= wa_link() ?>" target="_blank" rel="noopener noreferrer"
       class="hidden md:flex items-center gap-2 px-5 py-2.5 rounded-full text-sm font-semibold"
       style="background:linear-gradient(135deg,#00d4ff,#1a5cad);color:#fff;box-shadow:0 0 20px rgba(0,212,255,.3);">
      <?= svg_icon('whatsapp', 'w-4 h-4') ?> Fale Conosco
    </a>


    <button id="menu-btn" class="md:hidden text-white" aria-label="Abrir menu"
            onclick="document.getElementById('mobile-menu').classList.toggle('open')">
      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
      </svg>
    </button>
  </div>

  <div id="mobile-menu" role="menu" style="background:rgba(11,26,46,.99);">
    <div class="px-6 py-4 flex flex-col gap-4">
      <?php foreach (['#solucao'=>'Solução','#planos'=>'Planos','#beneficios'=>'Benefícios','#contato'=>'Contato','#sobre'=>'Sobre','#faq'=>'FAQ'] as $href => $label): ?>
        <a href="<?= $href ?>" class="text-gray-300 py-2 border-b border-gray-800"
           onclick="document.getElementById('mobile-menu').classList.remove('open')"><?= $label ?></a>
      <?php endforeach; ?>
      <a href="#ia" class="py-2 font-semibold border-b border-gray-800" style="color:var(--cyan);"
         onclick="document.getElementById('mobile-menu').classList.remove('open')">✦ Análise IA</a>
      <a href="/blog/" class="text-gray-300 py-2 border-b border-gray-800"
         onclick="document.getElementById('mobile-menu').classList.remove('open')">Blog</a>
      <a href="<?= htmlspecialchars($privacy_url, ENT_QUOTES, 'UTF-8') ?>" class="text-gray-300 py-2 border-b border-gray-800"
         onclick="document.getElementById('mobile-menu').classList.remove('open')">Política de privacidade</a>
      <a href="<?= wa_link() ?>" target="_blank" rel="noopener noreferrer"
         class="text-center py-3 rounded-full font-semibold text-white mt-2"
         style="background:linear-gradient(135deg,#00d4ff,#1a5cad);">WhatsApp</a>
    </div>
  </div>
</nav>

<main id="conteudo-principal">

<!-- ══════════════════════ HERO ══════════════════════ -->
<section id="hero" class="hero grid-bg" style="padding-top:80px;overflow:hidden;">
  <div class="hero-orb w-96 h-96" style="background:rgba(0,212,255,.12);top:-100px;right:-80px;"></div>
  <div class="hero-orb w-80 h-80" style="background:rgba(26,92,173,.2);bottom:-50px;left:-60px;"></div>

  <div class="max-w-7xl mx-auto px-6 py-20 w-full relative z-10">
    <!-- Selo Tron — canto superior direito -->
    <img src="/image/tron.png?v=<?= htmlspecialchars($tron_ver, ENT_QUOTES, 'UTF-8') ?>"
         alt="Tecnologia Tron - Desde 1986"
         width="370"
         height="135"
         decoding="async"
         fetchpriority="low"
         class="tron-neon hidden lg:block"
         style="position:absolute;top:0;right:1.5rem;width:370px;height:auto;aspect-ratio:827/302;pointer-events:none;z-index:5;">
    <div class="grid lg:grid-cols-2 gap-16 items-center">
      <!-- Copy -->
      <div>
        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full mb-6 text-xs font-semibold tracking-widest uppercase"
             style="background:rgba(0,212,255,.1);border:1px solid rgba(0,212,255,.2);color:var(--cyan);">
          <span class="w-2 h-2 rounded-full blink" style="background:var(--cyan);"></span>
          IOT · Condomínios Inteligentes
        </div>

        <h1 class="hero-lcp-heading syne font-extrabold leading-tight mb-6" style="font-size:clamp(2.2rem,5vw,3.8rem);">
          Monitore a água do<br>
          <span style="color:var(--cyan);" class="text-glow">seu condomínio</span><br>
          em tempo real.
        </h1>

        <p class="text-lg leading-relaxed mb-8" style="color:#8899bb;max-width:520px;">
          Chega de surpresas com falta d&apos;água. Sensores de precisão + plataforma web + alertas instantâneos + <span style="color:var(--cyan);font-weight:600;">análise IA de faturas</span>.
          Controle total na palma da mão do síndico.
        </p>

        <div class="flex flex-wrap gap-4 mb-6">
          <a href="<?= wa_link(urlencode('Olá! Gostaria de um orçamento para meu condomínio.')) ?>"
             target="_blank" rel="noopener noreferrer" class="btn-primary" data-track="cta_hero_orcamento">
            <?= svg_icon('whatsapp', 'w-5 h-5') ?> Solicitar orçamento grátis
          </a>
          <a href="#planos" class="btn-outline" data-track="cta_hero_planos">
            Ver planos <?= svg_icon('chevron-down', 'w-4 h-4') ?>
          </a>
          <a href="#solucao" class="btn-outline hidden sm:inline-flex" data-track="cta_hero_solucao">
            Como funciona
          </a>
        </div>
        <p class="text-sm mb-6" style="color:#6b7a99;">
          <span style="color:var(--cyan);font-weight:600;">Resposta em até 1 dia útil</span> · visita técnica em Santa Catarina · sem compromisso
        </p>

        <!-- Badge ANATEL -->
        <div class="flex items-center gap-2 mb-8">
          <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold"
                style="background:rgba(0,212,255,.08);border:1px solid rgba(0,212,255,.25);color:var(--cyan);">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
            </svg>
            Equipamentos com Selo ANATEL
          </span>
          <span class="text-xs" style="color:#8899bb;">· Hardware homologado e certificado</span>
        </div>

        <!-- Stats -->
        <div class="flex flex-wrap gap-6">
          <?php foreach ($stats as $i => $s): ?>
            <?php if ($i > 0): ?><div class="w-px" style="background:rgba(255,255,255,.1);"></div><?php endif; ?>
            <div>
              <div class="syne font-extrabold text-2xl hero-stat-val" style="color:var(--cyan);"><?= htmlspecialchars($s['value']) ?></div>
              <div class="text-xs text-gray-400 mt-1" style="white-space:pre-line;"><?= htmlspecialchars($s['label']) ?></div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Preview do painel (dashboard) — layout largo estilo janela de navegador -->
      <div class="relative flex flex-col items-center w-full">
        <div class="absolute w-96 h-96 rounded-full hidden sm:block" style="background:radial-gradient(circle,rgba(0,212,255,.14) 0%,transparent 70%);"></div>

        <div class="relative z-10 w-full max-w-[22rem] sm:max-w-[26rem] lg:max-w-[32rem]">
          <p class="text-center text-[11px] font-bold tracking-[0.2em] uppercase mb-2"
             style="color:rgba(0,212,255,.85);text-shadow:0 0 20px rgba(0,212,255,.25);">
            Painel web · demonstração
          </p>
          <div class="rounded-t-xl overflow-hidden"
               style="background:#1a2332;border:1px solid rgba(0,212,255,.35);border-bottom:none;box-shadow:0 32px 90px rgba(0,0,0,.6),0 0 60px rgba(0,212,255,.15);">
            <!-- “Chrome” de navegador -->
            <div class="flex items-center gap-2 px-3 py-2" style="background:#252f3f;border-bottom:1px solid rgba(0,0,0,.35);">
              <span class="flex gap-1.5 shrink-0" aria-hidden="true">
                <span class="w-2.5 h-2.5 rounded-full" style="background:#ff5f57;"></span>
                <span class="w-2.5 h-2.5 rounded-full" style="background:#febc2e;"></span>
                <span class="w-2.5 h-2.5 rounded-full" style="background:#28c840;"></span>
              </span>
              <div class="flex-1 min-w-0 rounded-md px-2 py-1 text-center text-[10px] font-mono truncate"
                   style="background:rgba(0,0,0,.35);color:#9db0c8;border:1px solid rgba(255,255,255,.06);">
                https://app.aquaiot.com.br/supervisao
              </div>
            </div>
          <div class="rounded-b-xl overflow-hidden"
               style="background:linear-gradient(180deg,#0f1c32 0%,#0a1628 100%);border:1px solid rgba(0,212,255,.28);border-top:none;box-shadow:inset 0 1px 0 rgba(255,255,255,.04);">
            <!-- Barra superior estilo app / dashboard -->
            <div class="flex items-center justify-between gap-2 px-3 py-2.5"
                 style="background:rgba(15,34,64,.95);border-bottom:1px solid rgba(0,212,255,.12);">
              <div class="flex items-center gap-2 min-w-0">
                <div class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0" style="background:rgba(0,212,255,.12);border:1px solid rgba(0,212,255,.2);">
                  <?= render_logo(26) ?>
                </div>
                <div class="min-w-0">
                  <p class="syne font-bold text-[11px] leading-tight truncate" style="color:#e8eef8;">Supervisão</p>
                  <p class="text-[10px] truncate" style="color:#6b7a99;">Blue Garden · SC</p>
                </div>
              </div>
              <div class="flex items-center gap-1.5 shrink-0">
                <span class="text-[9px] font-semibold px-2 py-0.5 rounded-full" style="background:rgba(34,197,94,.12);color:#4ade80;border:1px solid rgba(34,197,94,.25);">● Online</span>
                <span class="text-[9px] hidden sm:inline" style="color:#5c6b88;"><?= date('H:i') ?></span>
              </div>
            </div>

            <!-- Conteúdo do dashboard -->
            <div class="hero-dash-body p-3" style="color:#c8d4e8;">
              <!-- KPIs -->
              <div class="grid grid-cols-2 gap-2 mb-3">
                <div class="hero-dash-kpi">
                  <span style="color:#8899bb;font-size:9px;text-transform:uppercase;letter-spacing:.04em;">Consumo (mês)</span>
                  <strong class="syne" style="color:#00d4ff;">6,92 m³</strong>
                </div>
                <div class="hero-dash-kpi">
                  <span style="color:#8899bb;font-size:9px;text-transform:uppercase;letter-spacing:.04em;">Autonomia</span>
                  <strong class="syne" style="color:#a5e9ff;">38 h</strong>
                </div>
                <div class="hero-dash-kpi">
                  <span style="color:#8899bb;font-size:9px;text-transform:uppercase;letter-spacing:.04em;">Alertas hoje</span>
                  <strong class="syne" style="color:#22c55e;">0</strong>
                </div>
                <div class="hero-dash-kpi">
                  <span style="color:#8899bb;font-size:9px;text-transform:uppercase;letter-spacing:.04em;">Rede / MQTT</span>
                  <strong class="syne" style="color:#4ade80;">OK</strong>
                </div>
              </div>

              <!-- Níveis (barras + %) -->
              <p class="text-[9px] font-semibold uppercase tracking-wider mb-2" style="color:#8899bb;">Reservatórios</p>
              <?php
              $dash_tanks = [
                ['label' => 'Superior', 'pct' => 89, 'color' => '#22c55e', 'status' => 'Normal'],
                ['label' => 'Inferior', 'pct' => 45, 'color' => '#facc15', 'status' => 'Atenção'],
              ];
              foreach ($dash_tanks as $dt): ?>
              <div class="mb-2.5 rounded-lg px-2.5 py-2" style="background:rgba(0,0,0,.2);border:1px solid rgba(0,212,255,.1);">
                <div class="flex justify-between items-center mb-1">
                  <span style="color:#a8b8d8;font-weight:600;"><?= htmlspecialchars($dt['label']) ?></span>
                  <span class="syne font-bold" style="color:<?= $dt['color'] ?>;"><?= (int) $dt['pct'] ?>%</span>
                </div>
                <div class="hero-dash-bar-track">
                  <div class="hero-dash-bar-fill" style="width:<?= (int) $dt['pct'] ?>%;opacity:.95;box-shadow:0 0 12px rgba(0,212,255,.25);"></div>
                </div>
                <div class="flex justify-end mt-0.5">
                  <span class="text-[9px] font-medium" style="color:<?= $dt['color'] ?>;"><?= htmlspecialchars($dt['status']) ?></span>
                </div>
              </div>
              <?php endforeach; ?>

              <!-- Mini gráfico consumo 7 dias -->
              <div class="rounded-lg px-2 py-2 mb-2.5" style="background:rgba(0,0,0,.18);border:1px solid rgba(0,212,255,.1);">
                <div class="flex justify-between items-center mb-1">
                  <span class="text-[9px] font-semibold uppercase tracking-wider" style="color:#8899bb;">Consumo · 7 dias</span>
                  <span class="text-[9px]" style="color:#6b7a99;">m³ / dia</span>
                </div>
                <svg viewBox="0 0 200 48" class="w-full" style="max-height:52px;" preserveAspectRatio="none" aria-hidden="true">
                  <defs>
                    <linearGradient id="heroDashChartGrad" x1="0" y1="0" x2="0" y2="1">
                      <stop offset="0%" stop-color="#00d4ff" stop-opacity="0.35"/>
                      <stop offset="100%" stop-color="#1a5cad" stop-opacity="0.02"/>
                    </linearGradient>
                  </defs>
                  <path d="M0,38 L28,32 L56,36 L84,22 L112,28 L140,18 L168,24 L200,14 L200,48 L0,48 Z" fill="url(#heroDashChartGrad)"/>
                  <path class="hero-dash-chart-line" d="M0,38 L28,32 L56,36 L84,22 L112,28 L140,18 L168,24 L200,14" fill="none" stroke="#00d4ff" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
              </div>

              <!-- Bombas de recalque (estilo cartões do dashboard) -->
              <p class="text-[9px] font-semibold uppercase tracking-wider mb-1" style="color:#8899bb;">Bombas de recalque</p>
              <div class="hero-bomba-grid">
                <div class="hero-bomba-tile on">
                  <svg width="36" height="28" viewBox="0 0 56 42" fill="none" aria-hidden="true" style="opacity:.95;">
                    <path d="M4 9Q4 5 8 5L38 5Q42 5 42 9L42 31Q42 35 38 35L8 35Q4 35 4 31Z" fill="#071e38" stroke="rgba(0,210,255,.55)" stroke-width="1.1"/>
                    <g><circle cx="20" cy="20" r="9" fill="none" stroke="#00c8e8" stroke-width="1.3"/>
                    <line x1="20" y1="12" x2="20" y2="28" stroke="#00c8e8" stroke-width="1.1"/>
                    <line x1="12" y1="20" x2="28" y2="20" stroke="#00c8e8" stroke-width="1.1"/></g>
                    <rect x="33" y="7" width="13" height="26" rx="3" fill="#061928" stroke="rgba(0,210,255,.45)" stroke-width="1"/>
                  </svg>
                  <span style="color:#e8eef8;font-size:9px;font-weight:700;">Bomba 01</span>
                  <span style="color:#4ade80;font-size:8px;font-weight:700;">Ligada</span>
                  <span style="color:#6b7a99;font-size:7px;">2h 14m</span>
                </div>
                <div class="hero-bomba-tile">
                  <svg width="36" height="28" viewBox="0 0 56 42" fill="none" aria-hidden="true" style="opacity:.85;">
                    <path d="M4 9Q4 5 8 5L38 5Q42 5 42 9L42 31Q42 35 38 35L8 35Q4 35 4 31Z" fill="#07101e" stroke="rgba(255,255,255,.12)" stroke-width="1.1"/>
                    <g><circle cx="20" cy="20" r="9" fill="none" stroke="rgba(255,255,255,.15)" stroke-width="1.3"/></g>
                    <rect x="33" y="7" width="13" height="26" rx="3" fill="#050d18" stroke="rgba(255,255,255,.12)" stroke-width="1"/>
                  </svg>
                  <span style="color:#e8eef8;font-size:9px;font-weight:700;">Bomba 02</span>
                  <span style="color:#9ca3af;font-size:8px;font-weight:700;">Desligada</span>
                  <span style="color:#6b7a99;font-size:7px;">—</span>
                </div>
                <div class="hero-bomba-tile" style="opacity:.45;border-style:dashed;">
                  <svg width="36" height="28" viewBox="0 0 56 42" fill="none" aria-hidden="true">
                    <path d="M4 9Q4 5 8 5L38 5Q42 5 42 9L42 31Q42 35 38 35L8 35Q4 35 4 31Z" fill="#07101e" stroke="rgba(255,255,255,.1)" stroke-width="1.1"/>
                    <g><circle cx="20" cy="20" r="9" fill="none" stroke="rgba(255,255,255,.1)" stroke-width="1.3"/></g>
                    <rect x="33" y="7" width="13" height="26" rx="3" fill="#050d18" stroke="rgba(255,255,255,.08)" stroke-width="1"/>
                  </svg>
                  <span style="color:#8899bb;font-size:9px;font-weight:700;">Bomba 03</span>
                  <span style="color:#6b7a99;font-size:8px;font-weight:600;">Desabilitada</span>
                  <span style="color:#5c6b88;font-size:7px;">Kit opcional</span>
                </div>
              </div>

              <p class="text-center text-[9px] mt-2.5" style="color:#5c6b88;">Última atualização · há 12 s</p>
            </div>
          </div>
          </div>
        </div>

        <!-- Notificações (abaixo do mock — não sobrepõem o painel) -->
        <div class="hero-toast-row">
          <div class="hero-toast-card">
            <div class="w-8 h-8 rounded-full flex items-center justify-center shrink-0" style="background:rgba(34,197,94,.15);">
              <svg class="w-4 h-4" style="color:#22c55e;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
            </div>
            <div>
              <p class="text-xs font-semibold text-white">Alerta enviado</p>
              <p class="text-xs" style="color:#8899bb;">Nível baixo detectado</p>
            </div>
          </div>
          <div class="hero-toast-card">
            <div class="w-8 h-8 rounded-full flex items-center justify-center shrink-0" style="background:rgba(0,212,255,.15);color:#00d4ff;">
              <?= svg_icon('chart-bar', 'w-4 h-4') ?>
            </div>
            <div>
              <p class="text-xs font-semibold text-white">Relatório gerado</p>
              <p class="text-xs" style="color:#8899bb;">Mensal · <?php
  $meses = ['January'=>'Janeiro','February'=>'Fevereiro','March'=>'Março','April'=>'Abril','May'=>'Maio','June'=>'Junho','July'=>'Julho','August'=>'Agosto','September'=>'Setembro','October'=>'Outubro','November'=>'Novembro','December'=>'Dezembro'];
  echo ($meses[date('F')] ?? date('F')) . ' ' . date('Y');
?></p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex flex-col items-center gap-2 opacity-50">
    <span class="text-xs tracking-widest uppercase" style="color:#8899bb;">Saiba mais</span>
    <div class="w-px h-8" style="background:linear-gradient(to bottom,#8899bb,transparent);"></div>
  </div>
</section>


<!-- ═════════════��════════ TICKER ══════════════════════ -->
<div class="py-6 overflow-hidden" style="background:rgba(0,212,255,.05);border-top:1px solid rgba(0,212,255,.1);border-bottom:1px solid rgba(0,212,255,.1);">
  <p class="text-center text-xs font-semibold tracking-widest uppercase mb-4" style="color:rgba(0,212,255,.75);">
    Condomínios que confiam na AquaIOT
  </p>
  <div class="ticker-track flex gap-16 whitespace-nowrap" style="width:max-content;">
    <?php
    // Duplicar para loop contínuo
    $all = array_merge($clients, $clients);
    foreach ($all as $c): ?>
      <span class="text-sm font-semibold" style="color:rgba(136,153,187,.7);">● <?= htmlspecialchars($c) ?></span>
    <?php endforeach; ?>
  </div>
</div>


<!-- ══════════════════════ SOLUÇÃO ══════════════════════ -->
<section id="solucao" class="py-28 relative" style="background:var(--navy);">
  <div class="max-w-7xl mx-auto px-6">
    <div class="text-center mb-16 reveal">
      <?= section_badge('Nossa Solução') ?>
      <h2 class="syne font-extrabold mb-4" style="font-size:clamp(1.8rem,4vw,3rem);">
        Você ainda depende de <span style="color:var(--cyan);">boias analógicas?</span>
      </h2>
      <p class="text-lg max-w-2xl mx-auto" style="color:#8899bb;">
        A AquaIOT substitui o sistema antigo por sensores de precisão conectados à internet.
        Você vê tudo em tempo real, de qualquer lugar.
      </p>
    </div>

    <!-- Problema vs Solução -->
    <div class="grid md:grid-cols-2 gap-8 mb-20">
      <div class="rounded-2xl p-8 reveal-left" style="background:rgba(239,68,68,.05);border:1px solid rgba(239,68,68,.2);">
        <div class="flex items-center gap-3 mb-6">
          <div class="w-10 h-10 rounded-full flex items-center justify-center" style="background:rgba(239,68,68,.15);">
            <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
          </div>
          <h3 class="syne font-bold text-xl text-red-400">Sem monitoramento</h3>
        </div>
        <ul class="space-y-4">
          <?php foreach ([
            'Condôminos reclamam de falta d\'água de surpresa',
            'Bomba quebra sem que ninguém perceba',
            'Vistorias manuais consomem tempo e dinheiro',
            'Desperdício de água por transbordamento',
          ] as $item): ?>
          <li class="flex items-start gap-3">
            <span class="mt-1 w-5 h-5 flex-shrink-0 rounded-full flex items-center justify-center" style="background:rgba(239,68,68,.15);">
              <svg class="w-3 h-3 text-red-400" fill="currentColor" viewBox="0 0 20 20"><path d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"/></svg>
            </span>
            <span class="text-gray-300"><?= htmlspecialchars($item) ?></span>
          </li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div class="rounded-2xl p-8 reveal-right" style="background:rgba(0,212,255,.05);border:1px solid rgba(0,212,255,.2);">
        <div class="flex items-center gap-3 mb-6">
          <div class="w-10 h-10 rounded-full flex items-center justify-center" style="background:rgba(0,212,255,.15);color:var(--cyan);">
            <?= svg_icon('check', 'w-5 h-5') ?>
          </div>
          <h3 class="syne font-bold text-xl" style="color:var(--cyan);">Com AquaIOT</h3>
        </div>
        <ul class="space-y-4">
          <?php foreach ([
            'Alertas automáticos antes da falta d\'água',
            'Status das bombas em tempo real no celular',
            'Histórico e relatórios automáticos de consumo',
            'Análise IA de faturas — detecta cobranças incorretas',
            'Gestão preventiva — sem surpresas, sem custos extras',
          ] as $item): ?>
          <li class="flex items-start gap-3">
            <span class="mt-1 w-5 h-5 flex-shrink-0 rounded-full flex items-center justify-center" style="background:rgba(0,212,255,.15);">
              <svg class="w-3 h-3" style="color:var(--cyan);" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
            </span>
            <span class="text-gray-300"><?= htmlspecialchars($item) ?></span>
          </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>

    <!-- Features Grid -->
    <h3 class="syne font-bold text-center text-2xl mb-10 reveal">O que você pode acompanhar</h3>
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
      <?php
      $icon_paths = [
        'chart-bar' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>',
        'lightning-bolt' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>',
        'trending-up' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>',
        'bell' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>',
        'device-mobile' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2v-8a9 9 0 10-18 0v8a2 2 0 002 2H8z"/>',
        'switch-horizontal' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>',
        'calendar' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>',
        'document-report' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>',
        'sparkles'     => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>',
        'chart-pie'    => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/>',
        'shield-check' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>',
        'download'           => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>',
        'clock'              => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>',
        'exclamation-circle' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',
      ];
      foreach ($features as $i => $f):
        $delay    = ($i % 4) * 100;
        $hasBadge = !empty($f['badge']);
      ?>
      <div class="rounded-2xl p-6 card-hover reveal" data-delay="<?= $delay ?>"
           style="background:<?= $hasBadge ? 'linear-gradient(135deg,rgba(0,212,255,.08),rgba(26,92,173,.08))' : 'var(--navy-mid)' ?>;border:1px solid <?= $hasBadge ? 'rgba(0,212,255,.3)' : 'rgba(0,212,255,.1)' ?>;">
        <?php if ($hasBadge): ?>
          <span class="inline-block text-xs font-bold px-2 py-0.5 rounded-full mb-3 badge-glow"
                style="background:rgba(0,212,255,.15);color:var(--cyan);border:1px solid rgba(0,212,255,.25);"><?= htmlspecialchars($f['badge']) ?></span>
        <?php endif; ?>
        <div class="w-12 h-12 rounded-xl flex items-center justify-center mb-4" style="background:rgba(0,212,255,.1);">
          <svg class="w-6 h-6" style="color:var(--cyan);" fill="none" stroke="currentColor" viewBox="0 0 24 24"><?= $icon_paths[$f['icon']] ?? '' ?></svg>
        </div>
        <h4 class="syne font-bold mb-2"><?= htmlspecialchars($f['title']) ?></h4>
        <p class="text-sm" style="color:#8899bb;"><?= htmlspecialchars($f['desc']) ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>


<!-- ══════════════════════ IA DESTAQUE ══════════════════════ -->
<section id="ia" class="py-24 relative overflow-hidden" style="background:var(--navy);">
  <div class="absolute inset-0 pointer-events-none">
    <div class="hero-orb w-96 h-96" style="background:rgba(0,212,255,.06);top:-80px;left:-100px;"></div>
    <div class="hero-orb w-64 h-64" style="background:rgba(26,92,173,.1);bottom:-30px;right:-50px;"></div>
  </div>
  <div class="max-w-7xl mx-auto px-6 relative z-10">
    <div class="grid lg:grid-cols-2 gap-14 items-center">

      <!-- Texto explicativo -->
      <div class="reveal-left">
        <span class="inline-flex items-center gap-2 text-xs font-bold tracking-widest uppercase px-3 py-1 rounded-full mb-6 badge-glow"
              style="background:linear-gradient(135deg,rgba(0,212,255,.15),rgba(26,92,173,.15));border:1px solid rgba(0,212,255,.35);color:var(--cyan);">
          ✦ NOVO &nbsp;·&nbsp; Inteligência Artificial
        </span>
        <h2 class="syne font-extrabold mb-5" style="font-size:clamp(1.8rem,4vw,2.8rem);">
          IA analisa suas faturas e<br><span style="color:var(--cyan);">detecta cobranças incorretas</span>
        </h2>
        <p class="text-base leading-relaxed mb-8" style="color:#8899bb;">
          Carregue a fatura da concessionária e nossa IA compara o consumo cobrado com os dados reais do sensor.
          Ela identifica divergências, avalia riscos de vazamento e sugere ações concretas para reduzir custos.
        </p>
        <ul class="space-y-4 mb-8">
          <?php foreach ([
            'Detecta divergências entre consumo cobrado e medido pelo sensor',
            'Avalia risco de vazamento oculto com base em dados históricos',
            'Recomendações personalizadas para economia de água e energia',
            'Sugestão de ajuste nos setpoints do reservatório',
          ] as $item): ?>
          <li class="flex items-start gap-3">
            <span class="mt-1 w-5 h-5 flex-shrink-0 rounded-full flex items-center justify-center" style="background:rgba(0,212,255,.15);">
              <svg class="w-3 h-3" style="color:var(--cyan);" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
            </span>
            <span class="text-gray-300"><?= htmlspecialchars($item) ?></span>
          </li>
          <?php endforeach; ?>
        </ul>
        <a href="<?= wa_link(urlencode('Olá! Quero saber mais sobre a análise de faturas com Inteligência Artificial da AquaIOT.')) ?>"
           target="_blank" rel="noopener noreferrer" class="btn-primary">
          <?= svg_icon('whatsapp', 'w-5 h-5') ?>
          Saiba mais sobre a IA
        </a>
      </div>

      <!-- Card mock de análise IA -->
      <div class="reveal-right">
        <div class="rounded-2xl p-7" style="background:var(--navy-mid);border:1px solid rgba(0,212,255,.2);box-shadow:0 0 50px rgba(0,212,255,.07);">
          <div class="flex items-center justify-between mb-5">
            <span class="text-sm font-semibold" style="color:#8899bb;">&#129504; Análise IA · Fev/2025</span>
            <span class="px-3 py-1 rounded-full text-xs font-bold" style="background:rgba(34,197,94,.15);color:#22c55e;border:1px solid rgba(34,197,94,.3);">● Risco Baixo</span>
          </div>
          <p class="text-sm leading-relaxed mb-5" style="color:#c0ccdd;">
            Consumo da fatura <strong>(42 m³)</strong> está
            <strong style="color:var(--cyan);">5,5% acima</strong> dos dados do sensor <strong>(39,8 m³)</strong>.
            Recomendo verificar a leitura do hidrômetro da concessionária.
          </p>
          <div class="grid grid-cols-2 gap-3 mb-5">
            <div class="rounded-xl p-4 text-center" style="background:rgba(0,212,255,.05);border:1px solid rgba(0,212,255,.12);">
              <div class="text-2xl syne font-extrabold" style="color:#8899bb;">42 m³</div>
              <div class="text-xs mt-1" style="color:#8899bb;">Cobrado</div>
            </div>
            <div class="rounded-xl p-4 text-center" style="background:rgba(34,197,94,.05);border:1px solid rgba(34,197,94,.12);">
              <div class="text-2xl syne font-extrabold" style="color:#22c55e;">39,8 m³</div>
              <div class="text-xs mt-1" style="color:#8899bb;">Sensor AquaIOT</div>
            </div>
          </div>
          <div class="space-y-2 mb-5 text-sm">
            <div class="flex items-start gap-2">
              <span class="font-bold flex-shrink-0" style="color:var(--cyan);">→</span>
              <span style="color:#c0ccdd;">Solicitar revisão de leitura à concessionária</span>
            </div>
            <div class="flex items-start gap-2">
              <span class="font-bold flex-shrink-0" style="color:var(--cyan);">→</span>
              <span style="color:#c0ccdd;">Revisar setpoints: nível mín. superior recomendado 30%</span>
            </div>
          </div>
          <div class="flex items-center justify-between pt-4" style="border-top:1px solid rgba(0,212,255,.1);">
            <div class="flex items-center gap-2 text-sm font-bold" style="color:#22c55e;">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
              Economia estimada: até 8%
            </div>
       <!--     <span class="text-xs" style="color:#8899bb;">Powered by Claude AI</span> -->
          </div>
        </div>
      </div>

    </div>
  </div>
</section>


<!-- ══════════════════════ COMO FUNCIONA ══════════════════════ -->
<section class="py-28 relative" style="background:var(--navy-mid);">
  <div class="max-w-7xl mx-auto px-6">
    <div class="text-center mb-16 reveal">
      <?= section_badge('Como Funciona') ?>
      <h2 class="syne font-extrabold" style="font-size:clamp(1.8rem,4vw,3rem);">
        Simples de instalar, <span style="color:var(--cyan);">poderoso de usar</span>
      </h2>
    </div>

    <div class="relative">
      <div class="hidden lg:block absolute left-0 right-0 h-px" style="background:linear-gradient(90deg,transparent 5%,rgba(0,212,255,.3) 20%,rgba(0,212,255,.3) 80%,transparent 95%);top:56px;"></div>
      <div class="grid lg:grid-cols-4 gap-8">
        <?php
        $steps = [
          ['num'=>'1','title'=>'Visita Técnica',        'desc'=>'Nossa equipe visita o condomínio, analisa a infraestrutura e prepara o projeto personalizado.'],
          ['num'=>'2','title'=>'Instalação dos Sensores','desc'=>'Instalamos sondas hidrostáticas nos reservatórios e conectamos o sistema elétrico das bombas.'],
          ['num'=>'3','title'=>'Configuração',          'desc'=>'Configuramos alertas, usuários e preferências no app e na plataforma web.'],
          ['num'=>'4','title'=>'Monitoramento 24/7',    'desc'=>'Pronto! Controle total do sistema hídrico no celular, de qualquer lugar.'],
        ];
        foreach ($steps as $i => $s):
          $delay = $i * 150;
        ?>
        <div class="text-center reveal" data-delay="<?= $delay ?>">
          <div class="relative inline-block mb-6">
            <?php if ($i === 0): ?>
              <div class="w-14 h-14 rounded-full flex items-center justify-center mx-auto relative z-10 pulse-ring"
                   style="background:linear-gradient(135deg,#00d4ff,#1a5cad);box-shadow:0 0 20px rgba(0,212,255,.4);">
                <span class="syne font-bold text-xl text-white"><?= $s['num'] ?></span>
              </div>
            <?php else: ?>
              <div class="w-14 h-14 rounded-full flex items-center justify-center mx-auto"
                   style="background:rgba(0,212,255,.15);border:2px solid rgba(0,212,255,.4);">
                <span class="syne font-bold text-xl" style="color:var(--cyan);"><?= $s['num'] ?></span>
              </div>
            <?php endif; ?>
          </div>
          <h4 class="syne font-bold text-lg mb-3"><?= htmlspecialchars($s['title']) ?></h4>
          <p class="text-sm" style="color:#8899bb;"><?= htmlspecialchars($s['desc']) ?></p>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>


<!-- ══════════════════════ PLANOS ══════════════════════ -->
<section id="planos" class="py-28 relative" style="background:var(--navy);">
  <div class="max-w-7xl mx-auto px-6">
    <div class="text-center mb-16 reveal">
      <?= section_badge('Planos') ?>
      <h2 class="syne font-extrabold mb-4" style="font-size:clamp(1.8rem,4vw,3rem);">
        Do básico ao <span style="color:var(--cyan);">completo</span>
      </h2>
      <p class="text-lg" style="color:#8899bb;">Escolha o plano ideal para o seu condomínio</p>
    </div>

    <div class="grid md:grid-cols-3 gap-6 pt-8 items-start">
      <?php foreach ($plans as $plan): ?>
      <div class="rounded-2xl p-8 card-hover flex flex-col <?= $plan['featured'] ? 'plan-featured reveal' : 'reveal' ?>"
           style="<?= !$plan['featured'] ? 'background:var(--navy-mid);border:1px solid rgba(0,212,255,.15);' : '' ?> position:relative;">

        <?php if ($plan['featured']): ?>
          <!-- Mais Popular pill no topo -->
          <div class="absolute -top-4 left-1/2 -translate-x-1/2" style="z-index:2">
            <span class="px-4 py-1 rounded-full text-xs font-bold syne" style="background:linear-gradient(135deg,#00d4ff,#1a5cad);color:white;white-space:nowrap;">⭐ MAIS POPULAR</span>
          </div>
        <?php endif; ?>

        <?php if (!empty($plan['champion'])): ?>
          <!-- Faixa "Campeão de Vendas" — cantoneira superior direita (wrapper clip) -->
          <div style="position:absolute;top:0;right:0;width:110px;height:110px;overflow:hidden;border-radius:0 1rem 0 0;pointer-events:none;z-index:1;">
            <div style="position:absolute;top:22px;right:-26px;transform:rotate(45deg);background:linear-gradient(135deg,#f59e0b,#d97706);color:#1a1000;font-size:.52rem;font-weight:900;letter-spacing:.07em;padding:.25rem 2.6rem;box-shadow:0 2px 8px rgba(245,158,11,.35);white-space:nowrap;">
              🏆 CAMPEÃO DE VENDAS
            </div>
          </div>
        <?php endif; ?>

        <div class="mb-6" style="<?= $plan['featured'] ? 'padding-top:.5rem' : '' ?>">
          <span class="text-xs font-semibold tracking-widest uppercase px-3 py-1 rounded-full"
                style="background:<?= $plan['featured'] ? 'rgba(0,212,255,.15);color:var(--cyan)' : 'rgba(136,153,187,.1);color:#8899bb' ?>;">
            <?= htmlspecialchars($plan['badge']) ?>
          </span>
          <h3 class="syne font-extrabold text-3xl mt-4 mb-1"><?= htmlspecialchars($plan['name']) ?></h3>
          <p class="text-sm" style="color:#8899bb;"><?= htmlspecialchars($plan['desc']) ?></p>
        </div>
        <div class="mb-6">
          <span class="text-4xl syne font-extrabold" <?= $plan['featured'] ? 'style="color:var(--cyan);"' : '' ?>>
            <?= htmlspecialchars($plan['price']) ?>
          </span>
          <?php if ($plan['price_unit']): ?>
            <span class="text-sm" style="color:#8899bb;"> <?= htmlspecialchars($plan['price_unit']) ?></span>
          <?php endif; ?>
          <div class="mt-2 text-sm" style="color:#8899bb;"><?= htmlspecialchars($plan['note']) ?></div>
          <?php if (!empty($plan['offer'])): ?>
          <div class="mt-2 text-sm font-semibold" style="color:#22c55e;"><?= $plan['offer'] ?></div>
          <?php endif; ?>
        </div>
        <div class="section-divider mb-6"></div>
        <ul class="space-y-3 mb-8 flex-1">
          <?php foreach ($plan['items_ok'] as $item): echo plan_item($item, true); endforeach; ?>
          <?php foreach ($plan['items_no'] as $item): echo plan_item($item, false); endforeach; ?>
        </ul>
        <a href="<?= wa_link($plan['wa_msg']) ?>" target="_blank" rel="noopener noreferrer"
           class="block text-center py-3 rounded-xl font-semibold text-sm transition-all mt-auto"
           style="<?= $plan['featured']
              ? 'background:linear-gradient(135deg,#00d4ff,#1a5cad);color:white;box-shadow:0 8px 24px rgba(0,212,255,.3);'
              : 'border:1px solid rgba(0,212,255,.3);color:var(--cyan);' ?>">
          Solicitar Orçamento
        </a>
      </div>
      <?php endforeach; ?>
    </div>

    <p class="text-center text-sm mt-8 reveal" style="color:#8899bb;">
      * Preços por kit/reservatório. Condomínios com múltiplos reservatórios precisam de múltiplos kits.
      <a href="<?= wa_link() ?>" class="underline" style="color:var(--cyan);">Fale conosco</a> para um orçamento personalizado.
    </p>
  </div>
</section>


<!-- ══════════════════════ ROI ══════════════════════ -->
<section class="py-24" style="background:var(--navy);">
  <div class="max-w-7xl mx-auto px-6">
    <div class="text-center mb-14 reveal">
      <?= section_badge('Retorno sobre Investimento') ?>
      <h2 class="syne font-extrabold mb-4" style="font-size:clamp(1.8rem,4vw,3rem);">
        Quanto custa <span style="color:#ef4444;">não ter</span> o AquaIOT?
      </h2>
      <p class="text-lg max-w-2xl mx-auto" style="color:#8899bb;">
        Um único evento evitável já paga o sistema inteiro. Veja os números reais.
      </p>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
      <div class="rounded-2xl p-7 reveal-left roi-card" style="background:rgba(239,68,68,.04);border:1px solid rgba(239,68,68,.18);">
        <div class="text-4xl mb-4">🔧</div>
        <h4 class="syne font-bold text-lg mb-1">Manutenção corretiva de bomba</h4>
        <div class="text-3xl syne font-extrabold mb-1" style="color:#ef4444;">R$ 800 – 3.500</div>
        <p class="text-xs mb-4" style="color:#8899bb;">por evento de quebra ou falha</p>
        <p class="text-sm leading-relaxed" style="color:#8899bb;">Detecção tardia multiplica o custo do reparo e pode deixar moradores sem água por dias, gerando reclamações e multas.</p>
      </div>
      <div class="rounded-2xl p-7 reveal roi-card" style="background:rgba(239,68,68,.04);border:1px solid rgba(239,68,68,.18);">
        <div class="text-4xl mb-4">💧</div>
        <h4 class="syne font-bold text-lg mb-1">Transbordamento e desperdício</h4>
        <div class="text-3xl syne font-extrabold mb-1" style="color:#ef4444;">até R$ 140/mês</div>
        <p class="text-xs mb-4" style="color:#8899bb;">em água desperdiçada sem alertas de nível</p>
        <p class="text-sm leading-relaxed" style="color:#8899bb;">Sem monitoramento, reservatórios transbordam sistematicamente — elevando a conta d'água e comprometendo a sustentabilidade do condomínio.</p>
      </div>
      <div class="rounded-2xl p-7 reveal roi-card" style="background:rgba(239,68,68,.04);border:1px solid rgba(239,68,68,.18);">
        <div class="text-4xl mb-4">📄</div>
        <h4 class="syne font-bold text-lg mb-1">Divergências na fatura</h4>
        <div class="text-3xl syne font-extrabold mb-1" style="color:#ef4444;">R$ 50 – 200/mês</div>
        <p class="text-xs mb-4" style="color:#8899bb;">em cobranças incorretas não identificadas</p>
        <p class="text-sm leading-relaxed" style="color:#8899bb;">Sem dados precisos de consumo, erros de leitura e cobranças incorretas da concessionária passam despercebidos por meses ou anos.</p>
      </div>
      <div class="rounded-2xl p-7 reveal-right roi-card" style="background:rgba(239,68,68,.04);border:1px solid rgba(239,68,68,.18);">
        <div class="text-4xl mb-4">🚿</div>
        <h4 class="syne font-bold text-lg mb-1">Falta d'água sem aviso prévio</h4>
        <div class="text-3xl syne font-extrabold mb-1" style="color:#ef4444;">horas de crise</div>
        <p class="text-xs mb-4" style="color:#8899bb;">por falta de visibilidade da autonomia hídrica</p>
        <p class="text-sm leading-relaxed" style="color:#8899bb;">Sem saber quantas horas de água restam, o síndico não consegue agir preventivamente — e a surpresa vira reclamação de 100% dos moradores.</p>
      </div>
    </div>

    <div class="rounded-2xl p-8 text-center reveal" style="background:linear-gradient(135deg,rgba(0,212,255,.07),rgba(26,92,173,.07));border:1px solid rgba(0,212,255,.2);">
      <p class="syne font-extrabold text-xl md:text-2xl mb-3">
        Apenas <span style="color:var(--cyan);">1 manutenção emergencial evitada</span> já paga o AquaIOT por mais de 1 ano.
      </p>
      <p class="text-sm mb-6" style="color:#8899bb;">Gestão preventiva não é custo — é economia comprovada e contínua.</p>
      <a href="<?= wa_link(urlencode('Olá! Quero calcular quanto o AquaIOT pode economizar no meu condomínio.')) ?>"
         target="_blank" rel="noopener noreferrer" class="btn-primary">
        <?= svg_icon('whatsapp', 'w-5 h-5') ?>
        Calcular minha economia
      </a>
    </div>
  </div>
</section>


<!-- ══════════════════════ BENEFÍCIOS ══════════════════════ -->
<section id="beneficios" class="py-28" style="background:var(--navy-mid);">
  <div class="max-w-7xl mx-auto px-6">
    <div class="text-center mb-16 reveal">
      <?= section_badge('Benefícios') ?>
      <h2 class="syne font-extrabold" style="font-size:clamp(1.8rem,4vw,3rem);">
        Quem usa <span style="color:var(--cyan);">AquaIOT</span> não volta atrás
      </h2>
    </div>
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php foreach ($benefits as $b): ?>
      <div class="rounded-2xl p-7 card-hover reveal" style="background:rgba(0,212,255,.04);border:1px solid rgba(0,212,255,.1);">
        <div class="text-4xl mb-4"><?= $b['emoji'] ?></div>
        <h4 class="syne font-bold text-lg mb-2"><?= htmlspecialchars($b['title']) ?></h4>
        <p class="text-sm leading-relaxed" style="color:#8899bb;"><?= htmlspecialchars($b['desc']) ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>


<!-- ══════════════════════ DEPOIMENTOS ══════════════════════ -->
<section class="py-28" style="background:var(--navy);">
  <div class="max-w-7xl mx-auto px-6">
    <div class="text-center mb-16 reveal">
      <?= section_badge('Depoimentos') ?>
      <h2 class="syne font-extrabold" style="font-size:clamp(1.8rem,4vw,3rem);">
        O que nossos clientes <span style="color:var(--cyan);">dizem</span>
      </h2>
    </div>
    <div class="grid md:grid-cols-3 gap-6">
      <?php foreach ($testimonials as $i => $t):
        $anim = ['reveal-left','reveal','reveal-right'][$i] ?? 'reveal';
      ?>
      <div class="rounded-2xl p-7 card-hover <?= $anim ?>" style="background:var(--navy-mid);border:1px solid rgba(0,212,255,.1);">
        <div class="flex gap-1 mb-4"><?= render_stars($t['stars']) ?></div>
        <p class="text-sm leading-relaxed mb-6" style="color:#c0ccdd;">"<?= htmlspecialchars($t['text']) ?>"</p>
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-full flex items-center justify-center syne font-bold"
               style="background:linear-gradient(135deg,#00d4ff,#1a5cad);"><?= htmlspecialchars($t['initial']) ?></div>
          <div>
            <p class="font-semibold text-sm"><?= htmlspecialchars($t['name']) ?></p>
            <p class="text-xs" style="color:#8899bb;"><?= htmlspecialchars($t['role']) ?></p>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>


<!-- ══════════════════════ FORMULÁRIO DE CONTATO ══════════════════════ -->
<section id="contato" class="py-28 relative" style="background:var(--navy-mid);overflow:hidden;">
  <div class="hero-orb w-80 h-80" style="background:rgba(0,212,255,.07);top:-40px;right:-60px;pointer-events:none;"></div>
  <div class="max-w-6xl mx-auto px-6">
    <div class="text-center mb-16 reveal">
      <?= section_badge('Contato') ?>
      <h2 class="syne font-extrabold mb-4" style="font-size:clamp(1.8rem,4vw,3rem);">
        Vamos conversar sobre<br>o seu <span style="color:var(--cyan);">condomínio</span>?
      </h2>
      <p class="text-lg" style="color:#8899bb;">Preencha o formulário e entraremos em contato em até 24h.</p>
    </div>

    <div class="grid lg:grid-cols-5 gap-12 items-start">
      <!-- Form (3/5) -->
      <div class="lg:col-span-3 reveal-left">
        <form id="contact-form" novalidate>
          <!-- Honeypot anti-spam (invisible) -->
          <div style="position:absolute;left:-9999px;opacity:0;pointer-events:none;" aria-hidden="true">
            <input type="text" name="website" tabindex="-1" autocomplete="off">
          </div>

          <div class="grid sm:grid-cols-2 gap-5 mb-5">
            <div>
              <label class="form-label" for="name">Nome completo *</label>
              <input class="form-input" type="text" id="name" name="name" placeholder="João Silva" required autocomplete="name">
            </div>
            <div>
              <label class="form-label" for="email">E-mail *</label>
              <input class="form-input" type="email" id="email" name="email" placeholder="joao@email.com" required autocomplete="email">
            </div>
          </div>
          <div class="grid sm:grid-cols-2 gap-5 mb-5">
            <div>
              <label class="form-label" for="phone">Telefone / WhatsApp</label>
              <input class="form-input" type="tel" id="phone" name="phone" placeholder="(48) 99999-9999" autocomplete="tel">
            </div>
            <div>
              <label class="form-label" for="condo">Nome do Condomínio</label>
              <input class="form-input" type="text" id="condo" name="condo" placeholder="Cond. Exemplo">
            </div>
          </div>
          <div class="mb-5">
            <label class="form-label" for="plan">Plano de interesse</label>
            <select class="form-input" id="plan" name="plan">
              <option value="">Selecione um plano...</option>
              <?php foreach ($plans as $p): ?>
                <option value="<?= htmlspecialchars($p['badge']) ?>"><?= htmlspecialchars($p['badge']) ?> — <?= htmlspecialchars($p['name']) ?></option>
              <?php endforeach; ?>
              <option value="Não sei ainda">Ainda não sei, quero saber mais</option>
            </select>
          </div>
          <div class="mb-6">
            <label class="form-label" for="message">Mensagem *</label>
            <textarea class="form-input" id="message" name="message" rows="4"
                      placeholder="Conte um pouco sobre seu condomínio e o que você precisa..." required></textarea>
          </div>

          <div id="form-feedback" role="alert"></div>

          <button type="submit" class="btn-primary w-full mt-4" id="submit-btn">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            <span id="submit-text">Enviar Mensagem</span>
          </button>
          <p class="text-xs text-center mt-3" style="color:#8899bb;">Ou fale direto: <a href="<?= wa_link() ?>" target="_blank" style="color:var(--cyan);">WhatsApp <?= PHONE_DISPLAY ?></a></p>
        </form>
      </div>

      <!-- Contact Info (2/5) -->
      <div class="lg:col-span-2 space-y-6 reveal-right">
        <div class="rounded-2xl p-6" style="background:rgba(0,212,255,.05);border:1px solid rgba(0,212,255,.15);">
          <h4 class="syne font-bold text-lg mb-5" style="color:var(--cyan);">Fale conosco</h4>
          <div class="space-y-4">
            <a href="<?= wa_link() ?>" target="_blank" rel="noopener noreferrer"
               class="flex items-center gap-4 p-3 rounded-xl hover:bg-white/5 transition-colors group">
              <div class="w-10 h-10 rounded-full flex items-center justify-center" style="background:#25D366;">
                <?= svg_icon('whatsapp', 'w-5 h-5 text-white') ?>
              </div>
              <div>
                <p class="font-semibold text-sm">WhatsApp</p>
                <p class="text-xs" style="color:#8899bb;"><?= PHONE_DISPLAY ?></p>
              </div>
            </a>
            <a href="mailto:<?= EMAIL_CONTACT ?>"
               class="flex items-center gap-4 p-3 rounded-xl hover:bg-white/5 transition-colors group">
              <div class="w-10 h-10 rounded-full flex items-center justify-center" style="background:rgba(0,212,255,.15);color:var(--cyan);">
                <?= svg_icon('mail', 'w-5 h-5') ?>
              </div>
              <div>
                <p class="font-semibold text-sm">E-mail</p>
                <p class="text-xs" style="color:#8899bb;"><?= EMAIL_CONTACT ?></p>
              </div>
            </a>
            <div class="flex items-center gap-4 p-3">
              <div class="w-10 h-10 rounded-full flex items-center justify-center" style="background:rgba(0,212,255,.15);color:var(--cyan);">
                <?= svg_icon('location', 'w-5 h-5') ?>
              </div>
              <div>
                <p class="font-semibold text-sm">Localização</p>
                <p class="text-xs" style="color:#8899bb;"><?= COMPANY_CITY ?></p>
              </div>
            </div>
          </div>
        </div>

        <div class="rounded-2xl p-6" style="background:rgba(0,212,255,.05);border:1px solid rgba(0,212,255,.15);">
          <h4 class="syne font-bold mb-4">Proposta em 10 dias</h4>
          <p class="text-sm leading-relaxed" style="color:#8899bb;">
            Após o contato, nossa equipe elabora uma proposta personalizada para o seu condomínio válida por 10 dias,
            com visita técnica gratuita.
          </p>
          <div class="mt-4 flex items-center gap-2 text-sm" style="color:var(--cyan);">
            <div class="w-2 h-2 rounded-full blink" style="background:var(--cyan);"></div>
            Resposta em até 24h úteis
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


<!-- ══════════════════════ SOBRE ══════════════════════ -->
<section id="sobre" class="py-28 relative" style="background:var(--navy);">
  <div class="max-w-7xl mx-auto px-6">
    <div class="grid lg:grid-cols-2 gap-16 items-center">
      <div class="reveal-left">
        <?= section_badge('Sobre a AquaIOT') ?>
        <h2 class="syne font-extrabold mb-6" style="font-size:clamp(1.8rem,4vw,2.5rem);">
          Inovação, Precisão<br>e <span style="color:var(--cyan);">Sustentabilidade</span>
        </h2>
        <p class="text-base leading-relaxed mb-6" style="color:#8899bb;">
          A AquaIOT é uma empresa inovadora dedicada ao desenvolvimento de soluções tecnológicas que facilitam o
          controle de processos de monitoramento em condomínios, empreendimentos comerciais e industriais.
        </p>
        <p class="text-base leading-relaxed mb-8" style="color:#8899bb;">
          Nosso objetivo é integrar novas tecnologias aos variados processos de monitoramento, incluindo
          reservatórios superiores e inferiores e suas bombas, permitindo a identificação rápida e econômica
          de eventuais falhas.
        </p>
        <div class="flex flex-wrap items-center gap-6">
          <?php foreach ($team as $i => $member): ?>
            <?php if ($i > 0): ?><div class="w-px h-10" style="background:rgba(255,255,255,.1);"></div><?php endif; ?>
            <div>
              <p class="font-semibold"><?= htmlspecialchars($member['name']) ?></p>
              <p class="text-sm" style="color:#8899bb;"><?= htmlspecialchars($member['role']) ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="grid grid-cols-2 gap-5 reveal-right">
        <?php
        $about_cards = [
          ['value' => '+80',  'desc' => 'Condomínios atendidos em Santa Catarina'],
          ['value' => '24/7', 'desc' => 'Monitoramento contínuo sem interrupções'],
          ['value' => 'IOT',  'desc' => 'Tecnologia de ponta em internet das coisas'],
          ['value' => 'SC',   'desc' => 'Empresa catarinense com suporte local'],
        ];
        foreach ($about_cards as $c): ?>
        <div class="rounded-2xl p-6 text-center card-hover" style="background:rgba(0,212,255,.07);border:1px solid rgba(0,212,255,.15);">
          <div class="syne font-extrabold text-4xl mb-2" style="color:var(--cyan);"><?= $c['value'] ?></div>
          <p class="text-sm" style="color:#8899bb;"><?= $c['desc'] ?></p>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>


<!-- ════════════════════��═ SEGURANÇA ══════════════════════ -->
<div class="py-12" style="background:var(--navy);border-top:1px solid rgba(0,212,255,.07);border-bottom:1px solid rgba(0,212,255,.07);">
  <div class="max-w-7xl mx-auto px-6">
    <p class="text-center text-xs font-bold tracking-widest uppercase mb-8" style="color:#8899bb;">Segurança · Privacidade · Confiabilidade</p>
    <div class="flex flex-wrap justify-center items-center gap-8 md:gap-12">

      <!-- Selo ANATEL em destaque -->
      <div class="flex items-center gap-2 text-sm font-semibold trust-badge" style="color:var(--cyan);">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
        </svg>
        <span>Selo ANATEL</span>
      </div>

      <div class="w-px h-6 hidden md:block" style="background:rgba(0,212,255,.2);"></div>

      <?php foreach ([
        ['🔒', 'Dados criptografados em trânsito e em repouso'],
        ['👥', 'Multi-usuário com níveis de acesso distintos'],
        ['☁️', 'Nuvem com backup automático de histórico'],
        ['📋', 'Histórico auditável e rastreável completo'],
        ['⚡', 'Proteção ativa contra surtos elétricos'],
        ['🛡️', 'Detecção de anomalias em tempo real'],
      ] as [$ico, $txt]): ?>
      <div class="flex items-center gap-2 text-sm trust-badge" style="color:#8899bb;">
        <span class="text-xl"><?= $ico ?></span>
        <span><?= htmlspecialchars($txt) ?></span>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>


<!-- ══════════════════════ FAQ ══════════════════════ -->
<section id="faq" class="py-28" style="background:var(--navy-mid);">
  <div class="max-w-3xl mx-auto px-6">
    <div class="text-center mb-16 reveal">
      <?= section_badge('FAQ') ?>
      <h2 class="syne font-extrabold" style="font-size:clamp(1.8rem,4vw,3rem);">
        Perguntas <span style="color:var(--cyan);">frequentes</span>
      </h2>
    </div>

    <div class="space-y-3 reveal">
      <?php foreach ($faq as $i => $item): ?>
      <div class="rounded-2xl overflow-hidden" style="background:var(--navy);border:1px solid rgba(0,212,255,.1);">
        <button class="faq-btn w-full text-left px-6 py-5 flex justify-between items-center"
                onclick="toggleFaq(this)" aria-expanded="false">
          <span class="font-semibold pr-4"><?= htmlspecialchars($item['q']) ?></span>
          <svg class="faq-icon w-5 h-5 flex-shrink-0 transition-transform" style="color:var(--cyan);"
               fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v14M5 12l7 7 7-7"/>
          </svg>
        </button>
        <div class="faq-answer hidden px-6 pb-5">
          <p class="text-sm leading-relaxed" style="color:#8899bb;"><?= htmlspecialchars($item['a']) ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>


<!-- ══════════════════════ CTA FINAL ══════════════════════ -->
<section class="py-24 relative overflow-hidden" style="background:var(--navy);">
  <div class="hero-orb w-96 h-96" style="background:rgba(0,212,255,.1);top:-50px;right:-80px;"></div>
  <div class="hero-orb w-64 h-64" style="background:rgba(26,92,173,.15);bottom:-30px;left:-40px;"></div>

  <div class="max-w-4xl mx-auto px-6 text-center relative z-10 reveal">
    <?= section_badge('Pronto para modernizar?') ?>
    <h2 class="syne font-extrabold mb-6" style="font-size:clamp(2rem,5vw,3.5rem);">
      Transforme a gestão de água<br>do seu condomínio <span style="color:var(--cyan);">hoje</span>
    </h2>
    <p class="text-lg mb-10 max-w-2xl mx-auto" style="color:#8899bb;">
      Fale com nossos especialistas e receba um orçamento personalizado em menos de 24 horas.
    </p>
    <div class="flex flex-col sm:flex-row gap-4 justify-center">
      <a href="<?= wa_link() ?>" target="_blank" rel="noopener noreferrer" class="btn-primary">
        <?= svg_icon('whatsapp', 'w-5 h-5') ?>
        <?= PHONE_DISPLAY ?> · WhatsApp
      </a>
      <a href="mailto:<?= EMAIL_CONTACT ?>" class="btn-outline">
        <?= svg_icon('mail', 'w-5 h-5') ?>
        <?= EMAIL_CONTACT ?>
      </a>
    </div>
  </div>
</section>

</main>

<!-- ══════════════════════ FOOTER ══════════════════════ -->
<footer class="py-12" style="background:var(--navy);border-top:1px solid rgba(0,212,255,.1);">
  <div class="max-w-7xl mx-auto px-6">
    <div class="grid md:grid-cols-3 gap-10 mb-10">
      <div>
        <div class="flex items-center gap-3 mb-4">
          <div class="w-8 h-8"><?= render_logo(32) ?></div>
          <span class="syne font-bold text-lg">AQUA<span style="color:var(--cyan);">IOT</span></span>
        </div>
        <p class="text-sm leading-relaxed" style="color:#8899bb;">
          Inovação, Precisão e Sustentabilidade no monitoramento hídrico de condomínios e edificações inteligentes.
        </p>
      </div>
      <div>
        <h5 class="syne font-bold mb-4" style="color:var(--cyan);">Navegação</h5>
        <ul class="space-y-2 text-sm" style="color:#8899bb;">
          <?php foreach (['#solucao'=>'Nossa Solução','#ia'=>'Análise com IA','#planos'=>'Planos e Preços','#beneficios'=>'Benefícios','#contato'=>'Contato','#sobre'=>'Sobre a AquaIOT','#faq'=>'FAQ'] as $href => $label): ?>
            <li><a href="<?= $href ?>" class="hover:text-white transition-colors"><?= $label ?></a></li>
          <?php endforeach; ?>
            <li><a href="<?= htmlspecialchars($privacy_url, ENT_QUOTES, 'UTF-8') ?>" class="hover:text-white transition-colors">Política de privacidade</a></li>
            <li><a href="/blog/" class="hover:text-white transition-colors" style="color:var(--cyan);">Blog</a></li>
        </ul>
      </div>
      <div>
        <h5 class="syne font-bold mb-4" style="color:var(--cyan);">Contato</h5>
        <ul class="space-y-3 text-sm" style="color:#8899bb;">
          <li class="flex items-center gap-2">
            <?= svg_icon('whatsapp', 'w-4 h-4') ?>
            <a href="<?= wa_link() ?>" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors"><?= PHONE_DISPLAY ?></a>
          </li>
          <li class="flex items-center gap-2">
            <?= svg_icon('mail', 'w-4 h-4') ?>
            <a href="mailto:<?= EMAIL_CONTACT ?>" class="hover:text-white transition-colors"><?= EMAIL_CONTACT ?></a>
          </li>
          <li class="flex items-center gap-2">
            <?= svg_icon('location', 'w-4 h-4') ?>
            <?= COMPANY_CITY ?>
          </li>
        </ul>
      </div>
    </div>
    <div class="section-divider mb-6"></div>
    <div class="flex flex-col md:flex-row justify-between items-center gap-4 text-xs" style="color:#8899bb;">
      <p>© <?= date('Y') ?> <?= SITE_NAME ?> · Todos os direitos reservados</p>
      <p>IOT · Condomínios Inteligentes · Telemetria de Água</p>
    </div>
  </div>
</footer>


<!-- ══════════════════════ CTA FIXA (MOBILE) ══════════════════════ -->
<div id="sticky-cta-bar" class="lg:hidden" role="region" aria-label="Atalhos de contato">
  <div class="max-w-lg mx-auto flex gap-2 items-center">
    <a href="<?= wa_link(urlencode('Olá! Vi o site da AquaIOT e quero falar com um especialista.')) ?>"
       target="_blank" rel="noopener noreferrer"
       class="btn-primary flex-1 text-center !py-3 !text-sm" data-track="cta_sticky_whatsapp">
      <?= svg_icon('whatsapp', 'w-5 h-5') ?> WhatsApp agora
    </a>
    <a href="#planos" class="btn-outline !py-3 !px-4 !text-sm shrink-0" data-track="cta_sticky_planos">Planos</a>
  </div>
</div>

<!-- ══════════════════════ LGPD — COOKIES ══════════════════════ -->
<div id="cookie-consent" role="dialog" aria-labelledby="cookie-title" aria-live="polite">
  <div class="cookie-inner">
    <p id="cookie-title" class="text-sm font-semibold mb-2" style="color:var(--white);">Privacidade e cookies</p>
    <p class="text-xs leading-relaxed mb-3" style="color:#8899bb;">
      Usamos cookies e dados de navegação para medir audiência, melhorar o site e anúncios (quando aplicável), conforme nossa
      <a href="<?= htmlspecialchars($privacy_url, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer"
         class="underline decoration-cyan-500/50 hover:decoration-cyan-400" style="color:var(--cyan);font-weight:600;">política de privacidade</a>.
      Você pode aceitar tudo ou apenas o necessário ao funcionamento do site.
    </p>
    <div class="flex flex-wrap gap-2">
      <button type="button" id="cookie-accept" class="btn-primary !py-2 !px-4 !text-xs">Aceitar</button>
      <button type="button" id="cookie-reject" class="btn-outline !py-2 !px-4 !text-xs" style="border-color:rgba(136,153,187,.4);color:#8899bb;">Somente necessários</button>
      <a href="<?= htmlspecialchars($privacy_url, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer"
         class="btn-outline !py-2 !px-4 !text-xs w-full sm:w-auto text-center" style="border-color:rgba(0,212,255,.35);color:var(--cyan);">
        Ler política completa
      </a>
    </div>
  </div>
</div>

<!-- ══════════════════════ WHATSAPP FLOAT (DESKTOP) ══════════════════════ -->
<a href="<?= wa_link() ?>" target="_blank" rel="noopener noreferrer" aria-label="Falar pelo WhatsApp"
   class="hidden lg:flex fixed bottom-6 right-6 z-50 w-14 h-14 rounded-full items-center justify-center transition-all hover:scale-110"
   style="background:#25D366;box-shadow:0 4px 20px rgba(37,211,102,.5);" data-track="cta_float_whatsapp">
  <?= svg_icon('whatsapp', 'w-7 h-7 text-white') ?>
</a>


<!-- ══════════════════════ JAVASCRIPT ══════════════════════ -->
<script>
// ── ANALYTICS: dataLayer + gtag (GA4) + Meta Pixel ──
window.aquaiotTrack = function (eventName, params) {
  params = params || {};
  window.dataLayer = window.dataLayer || [];
  dataLayer.push(Object.assign({ event: eventName }, params));
  if (typeof gtag === 'function') {
    gtag('event', eventName, params);
  }
  if (typeof fbq === 'function') {
    try {
      if (eventName === 'whatsapp_click' || eventName === 'generate_lead') {
        fbq('track', 'Lead');
      }
      if (['whatsapp_click', 'generate_lead', 'planos_vistos', 'cta_click', 'email_click'].indexOf(eventName) !== -1) {
        fbq('trackCustom', eventName, params);
      }
    } catch (e) {}
  }
};

// ── Google Consent Mode v2 + Meta Pixel (só após consentimento “Aceitar”) ──
function applyGoogleConsentV2(granted) {
  if (typeof gtag !== 'function') return;
  if (granted) {
    gtag('consent', 'update', {
      ad_storage: 'granted',
      ad_user_data: 'granted',
      ad_personalization: 'granted',
      analytics_storage: 'granted'
    });
  } else {
    gtag('consent', 'update', {
      ad_storage: 'denied',
      ad_user_data: 'denied',
      ad_personalization: 'denied',
      analytics_storage: 'denied'
    });
  }
}

function loadMetaPixel() {
  var id = document.body && document.body.getAttribute('data-meta-pixel');
  if (!id || window.__aquaiotMetaLoaded) return;
  window.__aquaiotMetaLoaded = true;
  !(function (f, b, e, v, n, t, s) {
    if (f.fbq) return;
    n = f.fbq = function () {
      n.callMethod ? n.callMethod.apply(n, arguments) : n.queue.push(arguments);
    };
    if (!f._fbq) f._fbq = n;
    n.push = n;
    n.loaded = !0;
    n.version = '2.0';
    n.queue = [];
    t = b.createElement(e);
    t.async = !0;
    t.src = v;
    s = b.getElementsByTagName(e)[0];
    s.parentNode.insertBefore(t, s);
  })(window, document, 'script', 'https://connect.facebook.net/en_US/fbevents.js');
  fbq('init', id);
  fbq('track', 'PageView');
}

try {
  if (localStorage.getItem('aquaiot_cookie_pref') === 'all') {
    loadMetaPixel();
  }
} catch (e) {}

// ── NAVBAR + barra de leitura + CTA fixa (mobile) ──
const navbar = document.getElementById('navbar');
const scrollProgress = document.getElementById('scroll-progress');
const stickyCta = document.getElementById('sticky-cta-bar');
const docScrollHeight = () => Math.max(
  document.body.scrollHeight, document.documentElement.scrollHeight,
  document.body.offsetHeight, document.documentElement.offsetHeight
);
let __scrollRaf = 0;
window.addEventListener('scroll', () => {
  if (__scrollRaf) return;
  __scrollRaf = requestAnimationFrame(() => {
    __scrollRaf = 0;
    const y = window.scrollY;
    if (navbar) navbar.classList.toggle('scrolled', y > 50);
    if (scrollProgress) {
      const h = docScrollHeight() - window.innerHeight;
      scrollProgress.style.width = (h > 0 ? Math.min(100, (y / h) * 100) : 0) + '%';
    }
    if (stickyCta) stickyCta.classList.toggle('visible', y > 360);
  });
}, { passive: true });

// ── LGPD — banner de cookies ──
(function () {
  const cookieEl = document.getElementById('cookie-consent');
  const key = 'aquaiot_cookie_pref';
  if (cookieEl && !localStorage.getItem(key)) {
    setTimeout(() => cookieEl.classList.add('visible'), 1400);
  }
  document.getElementById('cookie-accept')?.addEventListener('click', () => {
    localStorage.setItem(key, 'all');
    cookieEl?.classList.remove('visible');
    applyGoogleConsentV2(true);
    loadMetaPixel();
    aquaiotTrack('cookie_consent', { event_category: 'lgpd', event_label: 'accept_all' });
  });
  document.getElementById('cookie-reject')?.addEventListener('click', () => {
    localStorage.setItem(key, 'necessary');
    cookieEl?.classList.remove('visible');
    applyGoogleConsentV2(false);
    aquaiotTrack('cookie_consent', { event_category: 'lgpd', event_label: 'necessary_only' });
  });
})();

// ── SCROLL REVEAL ──
const revealObserver = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      const delay = parseInt(entry.target.dataset.delay || 0);
      setTimeout(() => entry.target.classList.add('visible'), delay);
      revealObserver.unobserve(entry.target);
    }
  });
}, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

document.querySelectorAll('.reveal, .reveal-left, .reveal-right').forEach(el => revealObserver.observe(el));

// ── FAQ ──
function toggleFaq(btn) {
  const answer = btn.nextElementSibling;
  const icon   = btn.querySelector('.faq-icon');
  const isOpen = !answer.classList.contains('hidden');
  document.querySelectorAll('.faq-answer').forEach(a => a.classList.add('hidden'));
  document.querySelectorAll('.faq-icon').forEach(ic => ic.style.transform = '');
  btn.setAttribute('aria-expanded', 'false');
  if (!isOpen) {
    answer.classList.remove('hidden');
    icon.style.transform = 'rotate(180deg)';
    btn.setAttribute('aria-expanded', 'true');
  }
}

// ── CONTACT FORM (AJAX) ──
const form       = document.getElementById('contact-form');
const feedback   = document.getElementById('form-feedback');
const submitBtn  = document.getElementById('submit-btn');
const submitText = document.getElementById('submit-text');

if (form && feedback && submitBtn && submitText) form.addEventListener('submit', async (e) => {
  e.preventDefault();
  feedback.className = '';
  feedback.style.display = 'none';

  // Basic client-side validation
  const name    = form.name.value.trim();
  const email   = form.email.value.trim();
  const message = form.message.value.trim();
  if (!name || !email || !message) {
    feedback.textContent = 'Por favor, preencha os campos obrigatórios (*)';
    feedback.className   = 'error';
    return;
  }

  aquaiotTrack('form_submit', { event_category: 'conversao', event_label: 'formulario_contato' });

  submitBtn.disabled   = true;
  submitText.textContent = 'Enviando...';

  try {
    const res  = await fetch('contact/send.php', {
      method: 'POST',
      body: new FormData(form),
    });
    const data = await res.json();

    feedback.textContent = data.message;
    feedback.className   = data.success ? 'success' : 'error';

    if (data.success) {
      aquaiotTrack('generate_lead', { event_category: 'conversao', event_label: 'formulario_sucesso' });
      // Captura dados antes de resetar
      const waName  = form.name.value.trim();
      const waEmail = form.email.value.trim();
      const waPhone = form.phone.value.trim();
      const waCondo = form.condo.value.trim();
      const waPlan  = form.plan.value.trim();
      const waMsg   = form.message.value.trim();

      const lines = [
        'Olá! Acabei de preencher o formulário no site AquaIOT. Seguem meus dados:',
        '',
        `Nome: ${waName}`,
        `E-mail: ${waEmail}`,
      ];
      if (waPhone) lines.push(`Telefone: ${waPhone}`);
      if (waCondo) lines.push(`Condomínio: ${waCondo}`);
      if (waPlan)  lines.push(`Plano de interesse: ${waPlan}`);
      lines.push('', `Mensagem: ${waMsg}`);

      const waUrl = 'https://wa.me/<?= WHATSAPP_NUMBER ?>?text=' + encodeURIComponent(lines.join('\n'));

      form.reset();
      setTimeout(() => window.open(waUrl, '_blank'), 2000);
    }
  } catch (err) {
    feedback.textContent = 'Erro de conexão. Tente pelo WhatsApp.';
    feedback.className   = 'error';
  } finally {
    submitBtn.disabled   = false;
    submitText.textContent = 'Enviar Mensagem';
  }
});

// ── PHONE MASK ──
const phoneInput = document.getElementById('phone');
if (phoneInput) {
  phoneInput.addEventListener('input', (e) => {
    let v = e.target.value.replace(/\D/g, '').slice(0, 11);
    if (v.length > 10) v = v.replace(/^(\d{2})(\d{5})(\d{4})$/, '($1) $2-$3');
    else if (v.length > 6) v = v.replace(/^(\d{2})(\d{4})(\d*)$/, '($1) $2-$3');
    else if (v.length > 2) v = v.replace(/^(\d{2})(\d*)$/, '($1) $2');
    e.target.value = v;
  });
}

// ── SMOOTH SCROLL ──
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener('click', function(e) {
    e.preventDefault();
    const target = document.querySelector(this.getAttribute('href'));
    if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
  });
});

// ── COUNTER ANIMATION ──
function animateCount(el, target, prefix, suffix, duration) {
  let start = 0;
  const step = target / (duration / 16);
  const run  = () => {
    start = Math.min(start + step, target);
    el.textContent = prefix + Math.floor(start) + suffix;
    if (start < target) requestAnimationFrame(run);
  };
  requestAnimationFrame(run);
}

const counterObserver = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (!entry.isIntersecting) return;
    counterObserver.unobserve(entry.target);
    const raw = entry.target.dataset.count;
    if (!raw) return;
    const prefix = entry.target.dataset.prefix || '';
    const suffix = entry.target.dataset.suffix || '';
    animateCount(entry.target, parseInt(raw), prefix, suffix, 1800);
  });
}, { threshold: 0.5 });

document.querySelectorAll('[data-count]').forEach(el => counterObserver.observe(el));

// ── STATS COUNTER SETUP ──
// Torna os valores numéricos das estatísticas animáveis
document.querySelectorAll('.hero-stat-val').forEach(el => {
  const txt = el.textContent.trim();
  const match = txt.match(/^(\D*)(\d+)(.*)$/);
  if (match) {
    el.dataset.prefix = match[1];
    el.dataset.count  = match[2];
    el.dataset.suffix = match[3];
    counterObserver.observe(el);
  }
});

// ── ROI CARDS: custo vs economia toggle (hover) ──
document.querySelectorAll('.roi-card').forEach(card => {
  card.addEventListener('mouseenter', () => card.classList.add('roi-hover'));
  card.addEventListener('mouseleave', () => card.classList.remove('roi-hover'));
});

// ── RASTREAMENTO (GA4 / GTM / Meta via aquaiotTrack) ──
document.querySelectorAll('[data-track]').forEach(el => {
  el.addEventListener('click', () => {
    const href = el.getAttribute('href') || '';
    if (href.indexOf('wa.me') !== -1) return;
    const id = el.getAttribute('data-track') || '';
    aquaiotTrack('cta_click', { event_category: 'conversao', event_label: id });
  });
});

document.querySelectorAll('a[href*="wa.me"]').forEach(el => {
  el.addEventListener('click', () => {
    const sec = el.closest('section');
    const loc = (sec && sec.id) ? sec.id : (el.closest('nav') ? 'navbar' : 'pagina');
    const linkId = el.getAttribute('data-track') || '';
    aquaiotTrack('whatsapp_click', { event_category: 'conversao', event_label: loc, link_id: linkId });
  });
});

document.querySelectorAll('a[href^="mailto"]').forEach(el => {
  el.addEventListener('click', () => aquaiotTrack('email_click', { event_category: 'conversao' }));
});

document.querySelectorAll('a[href*="login.php"]').forEach(el => {
  el.addEventListener('click', () => aquaiotTrack('portal_access', { event_category: 'cliente_existente' }));
});

const planosSection = document.getElementById('planos');
if (planosSection) {
  const planosObserver = new IntersectionObserver(entries => {
    if (entries[0].isIntersecting) {
      aquaiotTrack('planos_vistos', { event_category: 'engajamento' });
      planosObserver.disconnect();
    }
  }, { threshold: 0.3 });
  planosObserver.observe(planosSection);
}
</script>

</body>
</html>
