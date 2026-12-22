<?php
/**
 * AquaIOT — Layout das páginas de serviço (/solucoes/...).
 * Uso: definir $meta e $content (HTML do corpo) antes de incluir.
 *
 * $meta = [
 *   'title'    => título da página (H1 e <title>),
 *   'seo_title'=> opcional, <title> diferente do H1,
 *   'seo_marca'=> opcional, false tira o " | AquaIOT" do <title> (quando passa de 60 caracteres),
 *   'description' => meta description,
 *   'slug'     => '' para o hub /solucoes/ ou 'individualizacao-de-agua-em-condominio',
 *   'kicker'   => selo acima do H1,
 *   'lead'     => parágrafo de abertura,
 *   'service'  => nome do serviço (schema Service); omitido no hub,
 *   'wa_msg'   => mensagem pronta do WhatsApp,
 *   'faq'      => [['q'=>..., 'a'=>...]],
 *   'artigos'  => [['slug'=>..., 'title'=>...]]  (blog relacionado),
 *   'updated'  => 'AAAA-MM-DD' (opcional)
 * ]
 */

require_once dirname(__DIR__, 3) . '/config.php';
require_once dirname(__DIR__, 3) . '/includes/site_base_url.php';
require_once __DIR__ . '/servicos.php';
require_once __DIR__ . '/icones.php';

aquaiot_send_staging_seo_headers();

$SITE_URL   = aquaiot_site_canonical_base_url();
$seo_robots = aquaiot_seo_robots_content();
$WA_NUMBER  = '5548998624844';
$slug       = (string) ($meta['slug'] ?? '');
$canonical  = $SITE_URL . '/solucoes/' . ($slug !== '' ? $slug . '/' : '');
$seoTitle   = ($meta['seo_title'] ?? $meta['title']) . (($meta['seo_marca'] ?? true) ? ' | AquaIOT' : '');
$waMsg      = $meta['wa_msg'] ?? 'Olá! Quero saber mais sobre o AquaIOT para o meu condomínio.';
$waUrl      = 'https://wa.me/' . $WA_NUMBER . '?text=' . rawurlencode($waMsg);
// Serviço já marcado no orçamento rápido, conforme a página.
$orcServ    = [
    'individualizacao-de-agua-em-condominio' => 'agua',
    'medidor-de-agua-individual-nb-iot'      => 'agua',
    'monitoramento-de-reservatorio'          => 'reservatorio',
    'monitoramento-de-bombas-dagua'          => 'bombas',
][$slug] ?? '';
$orcUrl     = '/orcamento/' . ($orcServ !== '' ? '?servico=' . $orcServ : '');
$ogImage    = $SITE_URL . '/image/og-image.png';
$outros     = array_filter(aquaiot_servicos(), static fn (array $s): bool => $s['slug'] !== $slug);
$j          = static fn ($v): string => json_encode($v, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

$crumbs = [['Home', $SITE_URL . '/'], ['Soluções', $SITE_URL . '/solucoes/']];
if ($slug !== '') {
    $crumbs[] = [$meta['title'], $canonical];
}
$graph = [[
    '@type' => 'BreadcrumbList',
    'itemListElement' => array_map(static fn (array $c, int $i): array => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0], 'item' => $c[1]], $crumbs, array_keys($crumbs)),
]];
if (! empty($meta['service'])) {
    $graph[] = [
        '@type' => 'Service',
        'name' => $meta['service'],
        'serviceType' => $meta['service'],
        'description' => $meta['description'],
        'url' => $canonical,
        'provider' => ['@type' => 'Organization', 'name' => 'AquaIOT', 'url' => $SITE_URL . '/', 'telephone' => '+55-48-99862-4844', 'sameAs' => aquaiot_same_as()],
        'areaServed' => ['@type' => 'Country', 'name' => 'Brasil'],
        'audience' => ['@type' => 'Audience', 'audienceType' => 'Condomínios, síndicos e administradoras'],
    ];
}
if (! empty($meta['faq'])) {
    $graph[] = [
        '@type' => 'FAQPage',
        'mainEntity' => array_map(static fn (array $f): array => ['@type' => 'Question', 'name' => $f['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']]], $meta['faq']),
    ];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= htmlspecialchars($seoTitle) ?></title>
<meta name="description" content="<?= htmlspecialchars($meta['description']) ?>">
<meta name="robots" content="<?= htmlspecialchars($seo_robots) ?>">
<link rel="canonical" href="<?= htmlspecialchars($canonical) ?>">
<meta property="og:type" content="website">
<meta property="og:locale" content="pt_BR">
<meta property="og:site_name" content="AquaIOT">
<meta property="og:url" content="<?= htmlspecialchars($canonical) ?>">
<meta property="og:title" content="<?= htmlspecialchars($meta['title']) ?>">
<meta property="og:description" content="<?= htmlspecialchars($meta['description']) ?>">
<meta property="og:image" content="<?= htmlspecialchars($ogImage) ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= htmlspecialchars($meta['title']) ?>">
<meta name="twitter:description" content="<?= htmlspecialchars($meta['description']) ?>">
<meta name="twitter:image" content="<?= htmlspecialchars($ogImage) ?>">
<meta name="theme-color" content="#0b1a2e">
<link rel="icon" href="/favicon.ico">
<script type="application/ld+json"><?= $j(['@context' => 'https://schema.org', '@graph' => $graph]) ?></script>

<script async src="https://www.googletagmanager.com/gtag/js?id=G-3LYEMSBN0Z"></script>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','G-3LYEMSBN0Z');</script>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<style>
:root{--navy:#0b1a2e;--navy2:#0f2240;--card:rgba(15,34,64,.7);--cyan:#00d4ff;--blue:#1a5cad;--white:#f0f4ff;--txt:#c8d4e8;--gray:#8899bb;--line:rgba(0,212,255,.12)}
*{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
body{font-family:'Montserrat',system-ui,sans-serif;background:var(--navy);color:var(--white);line-height:1.7;-webkit-font-smoothing:antialiased}
a{color:inherit}
img{max-width:100%;height:auto;display:block}
.wrap{max-width:1080px;margin:0 auto;padding:0 20px}
.topo{position:sticky;top:0;z-index:50;background:rgba(11,26,46,.95);backdrop-filter:blur(16px);border-bottom:1px solid rgba(0,212,255,.08)}
.topo .wrap{display:flex;align-items:center;justify-content:space-between;gap:12px;min-height:58px}
.marca{display:flex;align-items:center;gap:8px;text-decoration:none;font-weight:900;font-size:.95rem}
.marca span b{color:var(--cyan)}
.menu{display:flex;align-items:center;gap:18px;font-size:.82rem;font-weight:600}
.menu a{color:var(--gray);text-decoration:none}
.menu a:hover,.menu a[aria-current]{color:var(--white)}
.menu a.btn{color:#fff}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;border-radius:999px;font-weight:800;text-decoration:none;font-size:.92rem;padding:.8rem 1.5rem;background:linear-gradient(135deg,var(--cyan),var(--blue));color:#fff;box-shadow:0 8px 24px rgba(0,212,255,.22);transition:transform .15s}
.btn:hover{transform:translateY(-2px)}
.btn.sm{padding:.5rem 1rem;font-size:.8rem;box-shadow:none}
.btn.sec{background:transparent;border:1px solid rgba(0,212,255,.35);color:var(--cyan);box-shadow:none}
.trilha{font-size:.75rem;color:var(--gray);padding:22px 0 4px}
.trilha a{color:var(--gray);text-decoration:none}
.trilha a:hover{color:var(--white)}
.trilha span{margin:0 6px}
.hero{padding:22px 0 40px;border-bottom:1px solid var(--line)}
.selo{display:inline-block;padding:4px 12px;border-radius:999px;font-size:.7rem;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:var(--cyan);background:rgba(0,212,255,.08);border:1px solid rgba(0,212,255,.2);margin-bottom:16px}
.hero h1{font-size:clamp(1.7rem,4.4vw,2.7rem);font-weight:900;line-height:1.2;max-width:820px;margin-bottom:16px}
.hero p.lead{color:var(--txt);font-size:1.02rem;max-width:720px;margin-bottom:24px}
.hero .acoes{display:flex;flex-wrap:wrap;gap:12px}
.grade{display:grid;grid-template-columns:1fr;gap:40px;padding:40px 0}
@media(min-width:960px){.grade{grid-template-columns:minmax(0,1fr) 300px}}
.corpo h2{font-size:1.4rem;font-weight:800;margin:2.2rem 0 .8rem;padding-top:.5rem;border-top:1px solid var(--line)}
.corpo h2:first-child{margin-top:0;border-top:0;padding-top:0}
.corpo h3{font-size:1.06rem;font-weight:700;color:var(--cyan);margin:1.4rem 0 .4rem}
.corpo p{color:var(--txt);margin-bottom:1.05rem;font-size:.97rem}
.corpo ul,.corpo ol{margin:.4rem 0 1.1rem 1.3rem;color:var(--txt);font-size:.97rem}
.corpo li{margin-bottom:.45rem}
.corpo strong{color:var(--white)}
.corpo a{color:var(--cyan);text-underline-offset:3px}
.destaque{background:rgba(0,212,255,.07);border-left:3px solid var(--cyan);border-radius:0 10px 10px 0;padding:1rem 1.2rem;margin:1.4rem 0}
.destaque p{margin:0}
.cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:14px;margin:1.2rem 0 1.6rem}
.card{background:var(--card);border:1px solid var(--line);border-radius:14px;padding:18px}
.card h3{margin:0 0 6px;font-size:.98rem;color:var(--white)}
.card p{margin:0;font-size:.88rem;color:var(--txt)}
.card .ico{width:42px;height:42px;border-radius:12px;display:flex;align-items:center;justify-content:center;color:var(--cyan);background:rgba(0,212,255,.1);border:1px solid rgba(0,212,255,.18);margin-bottom:12px}
.passos{counter-reset:p;list-style:none;margin-left:0!important}
.passos li{counter-increment:p;position:relative;padding-left:46px;margin-bottom:14px}
.passos li:before{content:counter(p);position:absolute;left:0;top:0;width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:.85rem;color:var(--navy);background:var(--cyan)}
table.ficha{width:100%;border-collapse:collapse;margin:.6rem 0 1.6rem;font-size:.9rem}
table.ficha th,table.ficha td{padding:9px 12px;border-bottom:1px solid var(--line);text-align:left;vertical-align:top}
table.ficha th{color:var(--gray);font-weight:600;width:42%}
table.ficha td{color:var(--white);font-weight:600}
.fotos{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:14px;margin:1rem 0 1.6rem}
.fotos figure{background:#fff;border-radius:14px;overflow:hidden;border:1px solid var(--line)}
.fotos img{width:100%;aspect-ratio:1;object-fit:contain;padding:10px}
.fotos figcaption{background:var(--navy2);color:var(--txt);font-size:.8rem;padding:8px 12px}
.faq{margin:2.4rem 0;border:1px solid rgba(0,212,255,.15);border-radius:16px;overflow:hidden}
.faq>h2{margin:0!important;border:0!important;padding:1rem 1.3rem!important;font-size:1.1rem!important;background:rgba(0,212,255,.07)}
.faq details{border-top:1px solid rgba(0,212,255,.08);padding:1rem 1.3rem}
.faq summary{cursor:pointer;font-weight:700;font-size:.95rem;list-style:none;display:flex;justify-content:space-between;gap:12px}
.faq summary::-webkit-details-marker{display:none}
.faq summary:after{content:'+';color:var(--cyan);font-size:1.2rem;line-height:1}
.faq details[open] summary:after{content:'−'}
.faq details p{margin:.7rem 0 0;font-size:.92rem}
.cta{background:linear-gradient(135deg,rgba(0,212,255,.08),rgba(26,92,173,.12));border:1px solid rgba(0,212,255,.25);border-radius:18px;padding:28px;text-align:center;margin:2.4rem 0 0}
.cta h2{border:0!important;margin:0 0 8px!important;padding:0!important;font-size:1.25rem!important}
.cta p{color:var(--gray)!important;margin-bottom:18px!important}
.lateral{display:flex;flex-direction:column;gap:18px}
.caixa{background:rgba(15,34,64,.6);border:1px solid var(--line);border-radius:16px;padding:18px}
@media(min-width:960px){.lateral .fixa{position:sticky;top:76px}}
.caixa .tit{font-size:.7rem;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:var(--cyan);margin-bottom:12px}
.caixa a.item{display:block;text-decoration:none;padding:10px 12px;border-radius:10px;border:1px solid transparent;margin-bottom:6px;transition:border-color .2s,background .2s}
.caixa a.item:hover{border-color:rgba(0,212,255,.3);background:rgba(0,212,255,.05)}
.caixa a.item b{display:block;font-size:.86rem}
.caixa a.item small{color:var(--gray);font-size:.75rem;line-height:1.4;display:block}
.rodape{margin-top:56px;padding:34px 0;border-top:1px solid rgba(0,212,255,.08);background:rgba(6,13,24,.6);font-size:.82rem;color:var(--gray)}
.rodape .wrap{display:flex;flex-wrap:wrap;gap:18px;align-items:center;justify-content:space-between}
.rodape nav{display:flex;flex-wrap:wrap;gap:16px}
.rodape a{color:var(--gray);text-decoration:none}
.rodape a:hover{color:var(--white)}
@media(max-width:640px){.menu .some{display:none}.hero{padding-bottom:30px}.cta{padding:22px}}
</style>
</head>
<body>

<header class="topo">
  <div class="wrap">
    <a href="/" class="marca"><img src="/image/logo.png" width="30" height="30" alt="AquaIOT"><span>AQUA<b>IOT</b></span></a>
    <nav class="menu" aria-label="Principal">
      <a href="/solucoes/" class="some"<?= $slug === '' ? ' aria-current="page"' : '' ?>>Soluções</a>
      <a href="/blog/" class="some">Blog</a>
      <a href="<?= htmlspecialchars($waUrl) ?>" target="_blank" rel="noopener" class="btn sm">Fale conosco</a>
    </nav>
  </div>
</header>

<div class="wrap">
  <nav class="trilha" aria-label="Você está em">
    <?php foreach ($crumbs as $i => $c): ?>
      <?php if ($i > 0): ?><span>›</span><?php endif; ?>
      <?php if ($i < count($crumbs) - 1): ?><a href="<?= htmlspecialchars($c[1]) ?>"><?= htmlspecialchars($c[0]) ?></a><?php else: ?><b><?= htmlspecialchars($c[0]) ?></b><?php endif; ?>
    <?php endforeach; ?>
  </nav>

  <section class="hero">
    <div class="selo"><?= htmlspecialchars($meta['kicker'] ?? 'Soluções AquaIOT') ?></div>
    <h1><?= htmlspecialchars($meta['title']) ?></h1>
    <p class="lead"><?= htmlspecialchars($meta['lead']) ?></p>
    <div class="acoes">
      <a class="btn" href="<?= htmlspecialchars($orcUrl) ?>">Orçamento em 1 minuto</a>
      <a class="btn sec" href="/#planos">Ver planos</a>
    </div>
  </section>

  <div class="grade">
    <article class="corpo">
      <?= $content ?>

      <?php if (! empty($meta['faq'])): ?>
      <section class="faq">
        <h2>Perguntas frequentes</h2>
        <?php foreach ($meta['faq'] as $f): ?>
        <details>
          <summary><?= htmlspecialchars($f['q']) ?></summary>
          <p><?= htmlspecialchars($f['a']) ?></p>
        </details>
        <?php endforeach; ?>
      </section>
      <?php endif; ?>

      <section class="cta">
        <h2>Vamos avaliar o seu condomínio?</h2>
        <p>Responda 4 perguntas rápidas, veja a mensalidade aproximada e receba o orçamento pelo WhatsApp.</p>
        <div style="display:flex;flex-wrap:wrap;gap:12px;justify-content:center">
          <a class="btn" href="<?= htmlspecialchars($orcUrl) ?>">Fazer orçamento em 1 minuto</a>
          <a class="btn sec" href="<?= htmlspecialchars($waUrl) ?>" target="_blank" rel="noopener">WhatsApp · (48) 99862-4844</a>
        </div>
      </section>
    </article>

    <aside class="lateral">
      <div class="caixa fixa">
        <?php if ($slug !== ''): ?>
        <p class="tit">Outras soluções</p>
        <?php foreach ($outros as $s): ?>
        <a class="item" href="/solucoes/<?= htmlspecialchars($s['slug']) ?>/"><b><?= htmlspecialchars($s['nome']) ?></b><small><?= htmlspecialchars($s['resumo']) ?></small></a>
        <?php endforeach; ?>
        <?php endif; ?>
        <?php if (! empty($meta['artigos'])): ?>
        <p class="tit" style="margin-top:<?= $slug !== '' ? '16px' : '0' ?>">Para ler no blog</p>
        <?php foreach ($meta['artigos'] as $a): ?>
        <a class="item" href="/blog/<?= htmlspecialchars($a['slug']) ?>/"><b><?= htmlspecialchars($a['title']) ?></b></a>
        <?php endforeach; ?>
        <?php endif; ?>
        <p class="tit" style="margin-top:16px">App AquaIoT</p>
        <a href="<?= htmlspecialchars(PLAY_STORE_URL) ?>" target="_blank" rel="noopener" style="display:block;margin-left:-8px"><img src="/image/google-play-badge-pt.png" width="172" height="67" alt="Disponível no Google Play" loading="lazy"></a>
        <p style="font-size:.75rem;color:var(--gray);margin-top:4px">Para síndicos, administradoras e moradores.</p>
        <?php if (SOCIAL_INSTAGRAM !== ''): ?><p class="tit" style="margin-top:16px">Instagram</p><a class="item" href="<?= htmlspecialchars(SOCIAL_INSTAGRAM) ?>" target="_blank" rel="noopener me"><b>@aqua.iot</b><small>Dicas de gestão de água toda semana.</small></a><?php endif; ?>
      </div>
    </aside>
  </div>
</div>

<footer class="rodape">
  <div class="wrap">
    <a href="/" class="marca"><img src="/image/logo.png" width="24" height="24" alt="AquaIOT"><span>AQUA<b>IOT</b></span></a>
    <nav aria-label="Rodapé">
      <a href="/">Site</a>
      <a href="/solucoes/">Soluções</a>
      <a href="/blog/">Blog</a>
      <a href="/privacidade.php">Privacidade</a>
      <a href="/#contato">Contato</a>
    </nav>
    <p>© <?= date('Y') ?> AquaIOT · Florianópolis (SC), Brasil<?php if (defined('COMPANY_CNPJ')): ?> · <?= COMPANY_LEGAL_NAME ?> · CNPJ <?= COMPANY_CNPJ ?><?php endif; ?></p>
  </div>
</footer>
</body>
</html>
