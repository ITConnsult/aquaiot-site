<?php
/**
 * AquaIOT Blog — Layout compartilhado
 * Uso: definir $meta e $content antes de incluir este arquivo.
 *
 * $meta = [
 *   'title'       => string,
 *   'seo_title'   => string,   // opcional: <title> completo (até 60 caracteres), diferente do H1
 *   'description' => string,
 *   'slug'        => string,   // ex: 'como-monitorar-reservatorio-condominio'
 *   'date'        => string,   // ex: '2026-03-10'
 *   'date_fmt'    => string,   // ex: '10 de março de 2026'
 *   'readtime'    => string,   // ex: '6 min'
 *   'related'     => array of ['slug'=>..., 'title'=>..., 'desc'=>...]
 * ]
 */

require_once dirname(__DIR__, 3) . '/config.php';
require_once dirname(__DIR__, 3) . '/includes/site_base_url.php';
require_once dirname(__DIR__, 3) . '/includes/site_sitemap.php';

aquaiot_send_staging_seo_headers();

$SITE_URL  = aquaiot_site_canonical_base_url();
$seo_robots = aquaiot_seo_robots_content();
$WA_NUMBER = '5548998624844';
$WA_MSG    = urlencode('Olá! Quero saber mais sobre o AquaIOT para meu condomínio.');
$canonical = $SITE_URL . '/blog/' . $meta['slug'] . '/';
// Capa com IA (admin do blog) quando existe; senão a imagem gerada com o título.
$cover     = aquaiot_blog_cover($meta['slug']);
$og_image  = $cover ? $SITE_URL . $cover['path'] : $SITE_URL . '/image/og.php?slug=' . urlencode($meta['slug']);
[$og_w, $og_h] = $cover ? [1200, 675] : [1200, 630];
// Data de atualização: a do arquivo do artigo (republicação/edição), nunca antes da publicação.
$artigoFile   = (string) ($_SERVER['SCRIPT_FILENAME'] ?? '');
$date_mod     = $meta['updated'] ?? (is_file($artigoFile) ? date('Y-m-d', (int) filemtime($artigoFile)) : $meta['date']);
$date_mod     = max($date_mod, $meta['date']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= htmlspecialchars($meta['seo_title'] ?? $meta['title'] . ' | Blog AquaIOT') ?></title>
<meta name="description" content="<?= htmlspecialchars($meta['description']) ?>">
<meta name="robots" content="<?= htmlspecialchars($seo_robots, ENT_QUOTES, 'UTF-8') ?>">
<link rel="canonical" href="<?= $canonical ?>">

<!-- Open Graph -->
<meta property="og:type"        content="article">
<meta property="og:locale"      content="pt_BR">
<meta property="og:site_name"   content="AquaIOT">
<meta property="og:url"         content="<?= $canonical ?>">
<meta property="og:title"       content="<?= htmlspecialchars($meta['title']) ?>">
<meta property="og:description" content="<?= htmlspecialchars($meta['description']) ?>">
<meta property="og:image"       content="<?= $og_image ?>">
<meta property="og:image:width" content="<?= $og_w ?>">
<meta property="og:image:height" content="<?= $og_h ?>">
<meta property="og:image:alt"   content="<?= htmlspecialchars($meta['title']) ?>">
<meta property="article:published_time" content="<?= $meta['date'] ?>T08:00:00-03:00">
<meta property="article:modified_time" content="<?= $date_mod ?>T08:00:00-03:00">
<?php if ($cover): ?><link rel="preload" as="image" href="<?= htmlspecialchars($cover['path']) ?>" fetchpriority="high"><?php endif; ?>

<!-- Twitter Card -->
<meta name="twitter:card"        content="summary_large_image">
<meta name="twitter:title"       content="<?= htmlspecialchars($meta['title']) ?>">
<meta name="twitter:description" content="<?= htmlspecialchars($meta['description']) ?>">
<meta name="twitter:image"       content="<?= $og_image ?>">

<!-- Schema: Article + BreadcrumbList -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "Article",
      "headline": <?= json_encode($meta['title']) ?>,
      "description": <?= json_encode($meta['description']) ?>,
      "datePublished": "<?= $meta['date'] ?>T08:00:00-03:00",
      "dateModified": "<?= $date_mod ?>T08:00:00-03:00",
      "inLanguage": "pt-BR",
      "author": {"@type": "Organization", "name": "AquaIOT", "url": "<?= $SITE_URL ?>"},
      "publisher": {
        "@type": "Organization",
        "name": "AquaIOT",
        "logo": {"@type": "ImageObject", "url": "<?= $SITE_URL ?>/image/og-image.png"}
      },
      "mainEntityOfPage": {"@type": "WebPage", "@id": "<?= $canonical ?>"},
      "image": {"@type": "ImageObject", "url": "<?= $og_image ?>", "width": <?= $og_w ?>, "height": <?= $og_h ?>}
    },
    {
      "@type": "BreadcrumbList",
      "itemListElement": [
        {"@type": "ListItem", "position": 1, "name": "Home",    "item": "<?= $SITE_URL ?>"},
        {"@type": "ListItem", "position": 2, "name": "Blog",    "item": "<?= $SITE_URL ?>/blog/"},
        {"@type": "ListItem", "position": 3, "name": <?= json_encode($meta['title']) ?>, "item": "<?= $canonical ?>"}
      ]
    }
    <?php if (!empty($meta['faq'])): ?>
    ,{
      "@type": "FAQPage",
      "mainEntity": [
        <?php foreach ($meta['faq'] as $i => $faq): ?>
        <?= $i > 0 ? ',' : '' ?>{
          "@type": "Question",
          "name": <?= json_encode($faq['q']) ?>,
          "acceptedAnswer": {"@type": "Answer", "text": <?= json_encode($faq['a']) ?>}
        }
        <?php endforeach; ?>
      ]
    }
    <?php endif; ?>
  ]
}
</script>

<!-- Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-3LYEMSBN0Z"></script>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','G-3LYEMSBN0Z');</script>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/css/blog.css">
<link rel="icon" href="/favicon.ico">

<style>
:root{--navy:#0b1a2e;--navy-mid:#0f2240;--cyan:#00d4ff;--white:#f0f4ff;--gray:#8899bb;}
*{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
body{font-family:'Montserrat',sans-serif;background:var(--navy);color:var(--white);line-height:1.7}
nav{position:sticky;top:0;z-index:50;background:rgba(11,26,46,.95);backdrop-filter:blur(20px);border-bottom:1px solid rgba(0,212,255,.08);padding:.6rem 0}
/* Artigo */
.article-body h2{font-size:1.4rem;font-weight:800;color:var(--white);margin:2.2rem 0 .8rem;padding-top:.4rem;border-top:1px solid rgba(0,212,255,.12)}
.article-body h3{font-size:1.1rem;font-weight:700;color:#00d4ff;margin:1.5rem 0 .5rem}
.article-body p{color:#c8d4e8;margin-bottom:1.1rem;font-size:.97rem}
.article-body ul,.article-body ol{margin:.5rem 0 1.1rem 1.5rem;color:#c8d4e8;font-size:.97rem}
.article-body li{margin-bottom:.4rem}
.article-body strong{color:var(--white);font-weight:700}
.article-body a{color:#00d4ff;text-decoration:underline;text-underline-offset:3px}
.article-body a:hover{color:#fff}
.article-body .highlight{background:rgba(0,212,255,.07);border-left:3px solid #00d4ff;border-radius:0 8px 8px 0;padding:1rem 1.2rem;margin:1.4rem 0}
.article-body .highlight p{margin:0;color:#c8d4e8}
/* CTA */
.cta-block{background:linear-gradient(135deg,rgba(0,212,255,.08),rgba(26,92,173,.1));border:1px solid rgba(0,212,255,.25);border-radius:16px;padding:2rem;text-align:center;margin:2.5rem 0}
/* Card relacionado */
.rel-card{background:rgba(15,34,64,.7);border:1px solid rgba(0,212,255,.12);border-radius:12px;padding:1.2rem;transition:border-color .2s,transform .2s}
.rel-card:hover{border-color:rgba(0,212,255,.35);transform:translateY(-3px)}
::-webkit-scrollbar{width:5px}::-webkit-scrollbar-thumb{background:#1a5cad;border-radius:3px}
</style>
</head>
<body>

<!-- NAV -->
<nav>
  <div class="max-w-5xl mx-auto px-6 flex items-center justify-between">
    <a href="/" class="flex items-center gap-2">
      <img src="/image/logo.png" width="30" height="30" alt="AquaIOT" style="object-fit:contain">
      <span style="font-weight:900;font-size:.95rem">AQUA<span style="color:#00d4ff">IOT</span></span>
    </a>
    <div class="flex items-center gap-4">
      <a href="/blog/" style="color:var(--gray);font-size:.82rem;font-weight:600">← Blog</a>
      <a href="https://wa.me/<?= $WA_NUMBER ?>?text=<?= $WA_MSG ?>" target="_blank" rel="noopener"
         class="flex items-center gap-1.5 px-4 py-2 rounded-full text-sm font-bold"
         style="background:linear-gradient(135deg,#00d4ff,#1a5cad);color:#fff">
        Fale Conosco
      </a>
    </div>
  </div>
</nav>

<!-- BREADCRUMB -->
<div class="max-w-5xl mx-auto px-6 pt-6 pb-2">
  <nav aria-label="Breadcrumb" style="font-size:.75rem;color:var(--gray)">
    <a href="/" style="color:var(--gray);text-decoration:none">Home</a>
    <span class="mx-1.5">›</span>
    <a href="/solucoes/" style="color:var(--gray);text-decoration:none">Soluções</a>
      <a href="/blog/" style="color:var(--gray);text-decoration:none">Blog</a>
    <span class="mx-1.5">›</span>
    <span style="color:var(--white)"><?= htmlspecialchars($meta['title']) ?></span>
  </nav>
</div>

<!-- ARTICLE HEADER -->
<header class="max-w-5xl mx-auto px-6 py-8 border-b" style="border-color:rgba(0,212,255,.1)">
  <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full mb-5 text-xs font-bold tracking-widest uppercase"
       style="background:rgba(0,212,255,.08);border:1px solid rgba(0,212,255,.2);color:#00d4ff">
    Gestão de Condomínio
  </div>
  <h1 style="font-size:clamp(1.6rem,4vw,2.4rem);font-weight:900;line-height:1.25;margin-bottom:1rem">
    <?= htmlspecialchars($meta['title']) ?>
  </h1>
  <p style="color:var(--gray);font-size:.95rem;max-width:680px;margin-bottom:1.2rem">
    <?= htmlspecialchars($meta['description']) ?>
  </p>
  <div class="flex items-center gap-4 text-xs" style="color:var(--gray)">
    <span>📅 <?= $meta['date_fmt'] ?></span>
    <span>·</span>
    <span>⏱ <?= $meta['readtime'] ?> de leitura</span>
    <span>·</span>
    <span>✍️ Equipe AquaIOT</span>
  </div>
  <?php if ($cover): ?>
  <img src="<?= htmlspecialchars($cover['path']) ?>" width="1200" height="675" alt="<?= htmlspecialchars($meta['title']) ?>"
       fetchpriority="high" decoding="async"
       style="width:100%;height:auto;aspect-ratio:16/9;object-fit:cover;border-radius:16px;margin-top:1.6rem;border:1px solid rgba(0,212,255,.12)">
  <?php endif; ?>
</header>

<!-- ARTICLE BODY -->
<div class="max-w-5xl mx-auto px-6 py-10 lg:grid lg:grid-cols-3 lg:gap-12">
  <article class="lg:col-span-2 article-body">
    <?= $content ?>

    <!-- FAQ Section -->
    <?php if (!empty($meta['faq'])): ?>
    <div style="margin:2.5rem 0;border:1px solid rgba(0,212,255,.15);border-radius:16px;overflow:hidden">
      <div style="background:rgba(0,212,255,.07);padding:1rem 1.4rem;border-bottom:1px solid rgba(0,212,255,.12)">
        <h2 style="font-size:1.1rem;font-weight:800;margin:0;border:none;padding:0;color:var(--white)">Perguntas frequentes</h2>
      </div>
      <?php foreach ($meta['faq'] as $faq): ?>
      <details style="border-bottom:1px solid rgba(0,212,255,.08);padding:1rem 1.4rem">
        <summary style="cursor:pointer;font-weight:700;font-size:.95rem;color:var(--white);list-style:none;display:flex;justify-content:space-between;align-items:center">
          <?= htmlspecialchars($faq['q']) ?>
          <span style="color:#00d4ff;font-size:1.2rem;flex-shrink:0;margin-left:.8rem">+</span>
        </summary>
        <p style="margin-top:.8rem;color:#c8d4e8;font-size:.92rem;line-height:1.65"><?= htmlspecialchars($faq['a']) ?></p>
      </details>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- CTA final -->
    <div class="cta-block">
      <div style="font-size:1.5rem;margin-bottom:.5rem">💧</div>
      <h3 style="font-size:1.15rem;font-weight:800;color:var(--white);margin-bottom:.5rem;border:none;padding:0">
        Modernize a gestão de água do seu condomínio
      </h3>
      <p style="color:var(--gray);font-size:.88rem;margin-bottom:1.2rem">
        Monitoramento em tempo real, alertas automáticos e análise IA de faturas.<br>Instalação em até 3 dias, sem obras.
      </p>
      <a href="/orcamento/"
         class="inline-flex items-center gap-2 px-6 py-3 rounded-full font-bold text-sm"
         style="background:linear-gradient(135deg,#00d4ff,#1a5cad);color:#fff;box-shadow:0 8px 24px rgba(0,212,255,.25)">
        Fazer orçamento em 1 minuto
      </a>
    </div>
  </article>

  <!-- SIDEBAR -->
  <aside class="mt-10 lg:mt-0 space-y-6">
    <div class="rounded-2xl p-5" style="background:rgba(15,34,64,.6);border:1px solid rgba(0,212,255,.12);position:sticky;top:72px">
      <p class="text-xs font-bold tracking-widest uppercase mb-4" style="color:#00d4ff">Artigos relacionados</p>
      <div class="space-y-3">
        <?php foreach ($meta['related'] as $r): ?>
        <a href="/blog/<?= $r['slug'] ?>/" class="rel-card block text-decoration-none" style="text-decoration:none">
          <p class="font-bold text-sm mb-1" style="color:var(--white)"><?= htmlspecialchars($r['title']) ?></p>
          <p style="font-size:.75rem;color:var(--gray)"><?= htmlspecialchars($r['desc']) ?></p>
        </a>
        <?php endforeach; ?>
      </div>
      <?php
      // Solução do mesmo assunto (link interno do blog para as páginas de serviço).
      $solucaoMapa = [
          'individualizacao' => 'individualizacao-de-agua-em-condominio', 'rateio' => 'individualizacao-de-agua-em-condominio',
          'assembleia' => 'individualizacao-de-agua-em-condominio', 'reservatorio' => 'monitoramento-de-reservatorio',
          'falta-dagua' => 'monitoramento-de-reservatorio', 'bomba' => 'monitoramento-de-bombas-dagua',
          'fatura' => 'analise-de-conta-de-agua-com-ia', 'vazamento' => 'monitoramento-de-reservatorio',
          'checklist' => 'analise-de-conta-de-agua-com-ia',
      ];
      $solucaoSlug = null;
      foreach ($solucaoMapa as $chave => $alvo) {
          if (str_contains($meta['slug'], $chave)) { $solucaoSlug = $alvo; break; }
      }
      require_once dirname(__DIR__, 2) . '/solucoes/includes/servicos.php';
      require_once dirname(__DIR__, 2) . '/solucoes/includes/icones.php';
      $solucao = $solucaoSlug ? (array_values(array_filter(aquaiot_servicos(), static fn ($x) => $x['slug'] === $solucaoSlug))[0] ?? null) : null;
      ?>
      <?php if ($solucao): ?>
      <hr style="border-color:rgba(0,212,255,.1);margin:1.2rem 0">
      <p class="text-xs font-bold tracking-widest uppercase mb-3" style="color:#00d4ff">Solução AquaIOT</p>
      <a href="/solucoes/<?= htmlspecialchars($solucao['slug']) ?>/" class="rel-card block" style="text-decoration:none">
        <p class="font-bold text-sm mb-1" style="color:var(--white)"><span style="color:#00d4ff;display:inline-flex;vertical-align:-4px;margin-right:4px"><?= aquaiot_icone($solucao['icone'], 18) ?></span><?= htmlspecialchars($solucao['nome']) ?></p>
        <p style="font-size:.75rem;color:var(--gray)"><?= htmlspecialchars($solucao['resumo']) ?></p>
      </a>
      <?php endif; ?>
      <hr style="border-color:rgba(0,212,255,.1);margin:1.2rem 0">
      <p class="text-xs font-bold tracking-widest uppercase mb-3" style="color:#00d4ff">Fale com a gente</p>
      <a href="https://wa.me/<?= $WA_NUMBER ?>?text=<?= $WA_MSG ?>" target="_blank" rel="noopener"
         class="flex items-center justify-center gap-2 w-full py-2.5 rounded-xl text-sm font-bold"
         style="background:rgba(0,212,255,.1);border:1px solid rgba(0,212,255,.3);color:#00d4ff">
        WhatsApp · (48) 99862-4844
      </a>
    </div>
  </aside>
</div>

<!-- FOOTER -->
<footer class="mt-16 py-10 border-t" style="border-color:rgba(0,212,255,.08);background:rgba(6,13,24,.6)">
  <div class="max-w-5xl mx-auto px-6 flex flex-col md:flex-row items-center justify-between gap-4 text-sm" style="color:var(--gray)">
    <a href="/" class="flex items-center gap-2">
      <img src="/image/logo.png" width="24" height="24" alt="AquaIOT" style="object-fit:contain">
      <span style="font-weight:800;color:var(--white)">AQUA<span style="color:#00d4ff">IOT</span></span>
    </a>
    <div class="flex gap-6">
      <a href="/" style="color:var(--gray);text-decoration:none">Site</a>
      <a href="/solucoes/" style="color:var(--gray);text-decoration:none">Soluções</a>
      <a href="/blog/" style="color:var(--gray);text-decoration:none">Blog</a>
      <a href="/#contato" style="color:var(--gray);text-decoration:none">Contato</a>
    </div>
    <p style="font-size:.75rem">© <?= date('Y') ?> AquaIOT · Florianópolis (SC), Brasil<?php if (defined('COMPANY_CNPJ')): ?> · <?= COMPANY_LEGAL_NAME ?> · CNPJ <?= COMPANY_CNPJ ?><?php endif; ?></p>
  </div>
</footer>

</body>
</html>
