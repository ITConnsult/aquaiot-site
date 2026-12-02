<?php
require_once dirname(__DIR__, 2) . '/config.php';
require_once dirname(__DIR__, 2) . '/includes/site_base_url.php';
require_once dirname(__DIR__, 2) . '/includes/site_sitemap.php';

aquaiot_send_staging_seo_headers();

$SITE_URL  = aquaiot_site_canonical_base_url();
$seo_robots = aquaiot_seo_robots_content();
$WA_NUMBER = '5548998624844';
$WA_MSG    = urlencode('Olá! Quero saber mais sobre o AquaIOT.');

$artigos = [
  [
    'slug'     => 'individualizacao-consumo-agua-hidrometro-unico-condominio',
    'title'    => 'Individualização de consumo de água: quando o condomínio só tem um hidrômetro para todos',
    'desc'     => 'Rateio injusto, assembleia tensa e falta de dado: como medir por apartamento e integrar leituras à gestão — solução AquaIOT.',
    'date_fmt' => '10 de maio de 2026',
    'readtime' => '8 min',
    'emoji'    => '📐',
  ],
  [
    'slug'     => 'assembleia-condominio-agua-dados-sindico',
    'title'    => 'Assembleia do condomínio: como apresentar consumo de água com dados (e ganhar credibilidade)',
    'desc'     => 'Roteiro para síndicos, administradoras e síndicos profissionais: o que levar à assembleia, ordem da fala e erros que minam a confiança.',
    'date_fmt' => '12 de maio de 2026',
    'readtime' => '7 min',
    'emoji'    => '📊',
  ],
  [
    'slug'     => 'checklist-gestao-hidrica-mensal-condominio',
    'title'    => 'Checklist mensal de gestão hídrica para síndicos, administradoras e síndicos profissionais',
    'desc'     => 'Rotina em quatro frentes: documentos, reservatórios, bombas e rede interna — para reduzir emergências e custos.',
    'date_fmt' => '5 de maio de 2026',
    'readtime' => '8 min',
    'emoji'    => '✅',
  ],
  [
    'slug'     => 'fatura-agua-cobrada-errada',
    'title'    => 'Fatura de água cobrada a mais? Como identificar erro da concessionária',
    'desc'     => 'Saiba como comparar o consumo cobrado com os dados reais do hidrômetro e contestar cobranças incorretas da concessionária.',
    'date_fmt' => '6 de abril de 2026',
    'readtime' => '6 min',
    'emoji'    => '📄',
  ],
  [
    'slug'     => 'como-detectar-vazamento-condominio',
    'title'    => 'Como detectar vazamento de água em condomínio antes que a conta chegue',
    'desc'     => 'Técnicas automáticas e manuais para identificar vazamentos escondidos em condomínios — e agir antes do prejuízo.',
    'date_fmt' => '31 de março de 2026',
    'readtime' => '6 min',
    'emoji'    => '🔍',
  ],
  [
    'slug'     => 'bomba-dagua-condominio',
    'title'    => 'Bomba d\'água para condomínio: custos, tipos e como evitar troca emergencial',
    'desc'     => 'Entenda quanto custa trocar a bomba, por que elas quebram antes do tempo e como o monitoramento evita surpresas.',
    'date_fmt' => '24 de março de 2026',
    'readtime' => '7 min',
    'emoji'    => '⚡',
  ],
  [
    'slug'     => 'falta-dagua-no-condominio',
    'title'    => 'Falta d\'água no condomínio: causas, responsabilidades e como evitar de vez',
    'desc'     => 'Descubra as principais causas da falta d\'água em condomínios, quem responde por isso e como o monitoramento resolve o problema.',
    'date_fmt' => '17 de março de 2026',
    'readtime' => '7 min',
    'emoji'    => '🚿',
  ],
  [
    'slug'     => 'como-monitorar-reservatorio-condominio',
    'title'    => 'Como monitorar o reservatório do condomínio sem subir no telhado',
    'desc'     => 'Veja como sensores hidrostáticos conectados à internet substituem vistorias manuais e entregam o nível do reservatório em tempo real.',
    'date_fmt' => '10 de março de 2026',
    'readtime' => '6 min',
    'emoji'    => '💧',
  ],
];
$artigosDin = is_file(__DIR__ . '/includes/artigos_publicados.php')
  ? (require __DIR__ . '/includes/artigos_publicados.php')
  : [];
if (is_array($artigosDin) && $artigosDin !== []) {
  $slugsDin = array_column($artigosDin, 'slug');
  $artigos = array_merge(
    $artigosDin,
    array_values(array_filter($artigos, fn($a) => ! in_array($a['slug'], $slugsDin, true)))
  );
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Blog AquaIOT — Gestão de Água para Condomínios</title>
<meta name="description" content="Artigos sobre monitoramento de reservatórios, detecção de vazamentos, gestão de bombas e economia de água em condomínios. Dicas práticas para síndicos.">
<meta name="robots" content="<?= htmlspecialchars($seo_robots, ENT_QUOTES, 'UTF-8') ?>">
<link rel="canonical" href="<?= $SITE_URL ?>/blog/">
<meta property="og:type"        content="website">
<meta property="og:title"       content="Blog AquaIOT — Gestão de Água para Condomínios">
<meta property="og:description" content="Artigos práticos sobre gestão hídrica em condomínios: monitoramento, vazamentos, bombas e economia de água.">
<meta property="og:image"       content="<?= $SITE_URL ?>/image/og-image.png">
<meta property="og:url"         content="<?= $SITE_URL ?>/blog/">
<script type="application/ld+json">
<?= json_encode([
  '@context' => 'https://schema.org', '@type' => 'Blog', 'name' => 'Blog AquaIOT',
  'description' => 'Artigos sobre gestão de água em condomínios', 'url' => $SITE_URL . '/blog/', 'inLanguage' => 'pt-BR',
  'publisher' => ['@type' => 'Organization', 'name' => 'AquaIOT', 'url' => $SITE_URL],
  'blogPost' => array_map(fn($a) => ['@type' => 'BlogPosting', 'headline' => $a['title'], 'url' => $SITE_URL . '/blog/' . $a['slug'] . '/']
    + (($c = aquaiot_blog_cover($a['slug'])) ? ['image' => $SITE_URL . $c['path']] : []), $artigos),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>
</script>
<script async src="https://www.googletagmanager.com/gtag/js?id=G-3LYEMSBN0Z"></script>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','G-3LYEMSBN0Z');</script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/css/blog.css">
<link rel="icon" href="/favicon.ico">
<style>
:root{--navy:#0b1a2e;--navy-mid:#0f2240;--cyan:#00d4ff;--white:#f0f4ff;--gray:#8899bb;}
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Montserrat',sans-serif;background:var(--navy);color:var(--white)}
nav{background:rgba(11,26,46,.95);backdrop-filter:blur(20px);border-bottom:1px solid rgba(0,212,255,.08);padding:.6rem 0;position:sticky;top:0;z-index:50}
.card{background:rgba(15,34,64,.6);border:1px solid rgba(0,212,255,.1);border-radius:16px;padding:1.8rem;transition:border-color .25s,transform .25s;text-decoration:none;display:block;color:inherit}
.card:hover{border-color:rgba(0,212,255,.35);transform:translateY(-4px)}
::-webkit-scrollbar{width:5px}::-webkit-scrollbar-thumb{background:#1a5cad;border-radius:3px}
</style>
</head>
<body>

<nav>
  <div class="max-w-5xl mx-auto px-6 flex items-center justify-between">
    <a href="/" class="flex items-center gap-2">
      <img src="/image/logo.png" width="30" height="30" alt="AquaIOT" style="object-fit:contain">
      <span style="font-weight:900;font-size:.95rem">AQUA<span style="color:#00d4ff">IOT</span></span>
    </a>
    <div class="flex items-center gap-4">
      <a href="/" style="color:var(--gray);font-size:.82rem;font-weight:600">← Site</a>
      <a href="https://wa.me/<?= $WA_NUMBER ?>?text=<?= $WA_MSG ?>" target="_blank" rel="noopener"
         class="px-4 py-2 rounded-full text-sm font-bold"
         style="background:linear-gradient(135deg,#00d4ff,#1a5cad);color:#fff">
        Fale Conosco
      </a>
    </div>
  </div>
</nav>

<div class="max-w-5xl mx-auto px-6 py-14">
  <div class="text-center mb-12">
    <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full mb-5 text-xs font-bold tracking-widest uppercase"
         style="background:rgba(0,212,255,.08);border:1px solid rgba(0,212,255,.2);color:#00d4ff">
      Blog AquaIOT
    </div>
    <h1 style="font-size:clamp(1.8rem,4vw,2.8rem);font-weight:900;margin-bottom:1rem">
      Gestão de Água para <span style="color:#00d4ff">Condomínios</span>
    </h1>
    <p style="color:var(--gray);max-width:560px;margin:0 auto;font-size:.97rem">
      Artigos práticos para síndicos, síndicos profissionais, zeladores e administradoras sobre monitoramento hídrico, economia de água e gestão eficiente.
    </p>
  </div>

  <div class="grid md:grid-cols-2 gap-6">
    <?php foreach ($artigos as $i => $a): ?>
    <a href="/blog/<?= $a['slug'] ?>/" class="card <?= $i === 0 ? 'md:col-span-2' : '' ?>">
      <?php if ($capa = aquaiot_blog_cover($a['slug'])): ?>
      <img src="<?= htmlspecialchars($capa['path']) ?>" width="1200" height="675" alt="<?= htmlspecialchars($a['title']) ?>"
           loading="<?= $i < 2 ? 'eager' : 'lazy' ?>" decoding="async"
           style="width:100%;height:auto;aspect-ratio:16/9;object-fit:cover;border-radius:10px;margin-bottom:1rem">
      <?php else: ?>
      <div style="font-size:<?= $i === 0 ? '2rem' : '1.6rem' ?>;margin-bottom:.8rem"><?= $a['emoji'] ?></div>
      <?php endif; ?>
      <div class="flex items-center gap-3 mb-3">
        <span style="font-size:.7rem;color:var(--gray)"><?= $a['date_fmt'] ?></span>
        <span style="color:rgba(136,153,187,.4)">·</span>
        <span style="font-size:.7rem;color:var(--gray)">⏱ <?= $a['readtime'] ?></span>
      </div>
      <h2 style="font-size:<?= $i === 0 ? '1.25rem' : '1rem' ?>;font-weight:800;margin-bottom:.6rem;line-height:1.35">
        <?= htmlspecialchars($a['title']) ?>
      </h2>
      <p style="color:var(--gray);font-size:.875rem;line-height:1.6"><?= htmlspecialchars($a['desc']) ?></p>
      <div class="mt-4 flex items-center gap-1.5" style="color:#00d4ff;font-size:.8rem;font-weight:700">
        Ler artigo <span>→</span>
      </div>
    </a>
    <?php endforeach; ?>
  </div>
</div>

<footer class="mt-16 py-8 border-t" style="border-color:rgba(0,212,255,.08);background:rgba(6,13,24,.5)">
  <div class="max-w-5xl mx-auto px-6 flex flex-col md:flex-row items-center justify-between gap-3 text-sm" style="color:var(--gray)">
    <a href="/" class="flex items-center gap-2">
      <img src="/image/logo.png" width="22" height="22" alt="AquaIOT" style="object-fit:contain">
      <span style="font-weight:800;color:var(--white)">AQUA<span style="color:#00d4ff">IOT</span></span>
    </a>
    <div class="flex gap-5">
      <a href="/" style="color:var(--gray);text-decoration:none">Site</a>
      <a href="/#planos" style="color:var(--gray);text-decoration:none">Planos</a>
      <a href="/#contato" style="color:var(--gray);text-decoration:none">Contato</a>
    </div>
    <p style="font-size:.75rem">© <?= date('Y') ?> AquaIOT · SC, Brasil</p>
  </div>
</footer>
</body>
</html>
