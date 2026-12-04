<?php
/**
 * Landing — navbar + abertura de <main> + secção hero.
 * Requer no âmbito do index: $stats, $privacy_url, $tron_ver (helpers/config).
 */
$nav_primary = [
    '#individualizacao' => ['label' => 'Por unidade', 'mobile' => 'Individualização de consumo'],
    '#solucao'          => ['label' => 'Monitoramento', 'mobile' => 'Monitoramento e solução'],
    '#planos'           => ['label' => 'Planos', 'mobile' => 'Planos e preços'],
    '/blog/'            => ['label' => 'Blog', 'mobile' => 'Blog'],
    '#contato'          => ['label' => 'Contato', 'mobile' => 'Contato'],
];
$nav_secondary = [
    '/solucoes/'  => 'Soluções',
    '#beneficios' => 'Benefícios',
    '#sobre'      => 'Sobre',
    '#faq'        => 'FAQ',
    '#ia'         => 'Análise com IA',
];
?>
<!-- ══════════════════════ NAVBAR ══════════════════════ -->
<nav id="navbar" role="navigation" aria-label="Menu principal">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 navbar-row">
    <a href="#hero" class="navbar-brand group" aria-label="<?= SITE_NAME ?> — Início">
      <div class="w-11 h-11 lg:w-14 lg:h-14 shrink-0"><?= render_logo(48, false) ?></div>
      <span class="syne font-bold tracking-wide hidden sm:inline">AQUA<span style="color:var(--cyan)">IOT</span></span>
    </a>

    <div class="navbar-links" role="menubar">
      <?php foreach ($nav_primary as $href => $item):
        $isFirst = ($href === '#individualizacao');
      ?>
        <a href="<?= $href ?>" class="navbar-link<?= $isFirst ? ' navbar-link--highlight' : '' ?>"
           role="menuitem" title="<?= htmlspecialchars($item['mobile']) ?>"><?= htmlspecialchars($item['label']) ?></a>
      <?php endforeach; ?>
    </div>

    <div class="navbar-actions">
      <a href="/aquaiot-v2/login.php" class="navbar-btn-portal">Portal</a>
      <a href="<?= wa_link() ?>" target="_blank" rel="noopener noreferrer" class="navbar-btn-cta">
        <?= svg_icon('whatsapp', 'w-4 h-4') ?> Orçamento
      </a>
    </div>

    <button type="button" id="menu-btn" class="navbar-menu-btn" aria-label="Abrir menu"
            aria-expanded="false" aria-controls="mobile-menu"
            onclick="var m=document.getElementById('mobile-menu'); m.classList.toggle('open'); this.setAttribute('aria-expanded', m.classList.contains('open'));">
      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
      </svg>
    </button>
  </div>

  <div id="mobile-menu" role="menu" style="background:rgba(11,26,46,.99);">
    <div class="px-6 py-4 flex flex-col">
      <?php foreach ($nav_primary as $href => $item): ?>
        <a href="<?= $href ?>" class="text-gray-200 py-3 border-b border-gray-800 font-medium"
           onclick="document.getElementById('mobile-menu').classList.remove('open'); document.getElementById('menu-btn').setAttribute('aria-expanded','false');"><?= htmlspecialchars($item['mobile']) ?></a>
      <?php endforeach; ?>
      <a href="/aquaiot-v2/login.php" class="text-gray-300 py-3 border-b border-gray-800 text-sm"
         onclick="document.getElementById('mobile-menu').classList.remove('open')">Acessar Portal</a>

      <p class="text-[10px] font-bold tracking-widest uppercase mt-5 mb-2" style="color:var(--gray-dim);">Mais no site</p>
      <?php foreach ($nav_secondary as $href => $label): ?>
        <a href="<?= $href ?>" class="text-gray-400 py-2 text-sm"
           onclick="document.getElementById('mobile-menu').classList.remove('open')"><?= htmlspecialchars($label) ?></a>
      <?php endforeach; ?>
      <a href="<?= htmlspecialchars($privacy_url, ENT_QUOTES, 'UTF-8') ?>" class="text-gray-400 py-2 text-sm"
         onclick="document.getElementById('mobile-menu').classList.remove('open')">Política de privacidade</a>

      <a href="<?= wa_link() ?>" target="_blank" rel="noopener noreferrer"
         class="text-center py-3 rounded-full font-semibold text-white mt-5"
         style="background:linear-gradient(135deg,#00d4ff,#1a5cad);">Fale Conosco</a>
    </div>
  </div>
</nav>

<main id="conteudo-principal">

<!-- ══════════════════════ HERO ══════════════════════ -->
<section id="hero" class="hero grid-bg" style="padding-top:80px;overflow:hidden;">
  <div class="hero-orb w-96 h-96" style="background:rgba(0,212,255,.12);top:-100px;right:-80px;"></div>
  <div class="hero-orb w-80 h-80" style="background:rgba(26,92,173,.2);bottom:-50px;left:-60px;"></div>

  <div class="max-w-7xl mx-auto px-6 py-20 w-full relative z-10">
    <!-- Selo Tron — 370px (1x) / 740px (2x); lazy (decorativo, só desktop) -->
    <?php
    $tron_q = htmlspecialchars($tron_ver, ENT_QUOTES, 'UTF-8');
    $tron_srcset_webp = '/image/tron-370.webp?v=' . $tron_q . ' 370w, /image/tron-740.webp?v=' . $tron_q . ' 740w';
    ?>
    <picture class="tron-neon hidden lg:block"
             style="position:absolute;top:0;right:1.5rem;width:370px;pointer-events:none;z-index:5;">
      <source type="image/webp"
              srcset="<?= $tron_srcset_webp ?>"
              sizes="370px" />
      <img src="/image/tron-370.png?v=<?= $tron_q ?>"
           alt="Tecnologia Tron - Desde 1986"
           width="370"
           height="135"
           loading="lazy"
           decoding="async"
           fetchpriority="low"
           style="width:100%;height:auto;aspect-ratio:370/135;display:block;" />
    </picture>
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

        <p class="text-lg leading-relaxed mb-6" style="color:var(--gray);max-width:520px;">
          Chega de surpresas com falta d&apos;água. Sensores de precisão + plataforma web + alertas instantâneos + <span style="color:var(--cyan);font-weight:600;">análise IA de faturas</span>.
          Controle total na palma da mão do síndico.
        </p>
        <p class="text-sm leading-relaxed mb-8" style="color:var(--gray-muted);max-width:520px;">
          <a href="#individualizacao" class="hover:underline" style="color:var(--cyan);font-weight:600;">Novo:</a>
          individualização de consumo por apartamento com leitura e monitoramento em tempo real no aplicativo.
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
        <p class="text-sm mb-6" style="color:var(--gray-muted);">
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
          <span class="text-xs" style="color:var(--gray);">· Hardware homologado e certificado</span>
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

      <!-- Preview do painel (dashboard) — simplificado no mobile (LCP / Speed Index) -->
      <div class="hero-dash-preview relative flex flex-col items-center w-full">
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
                  <p class="text-[10px] truncate" style="color:var(--gray-muted);">Blue Garden · SC</p>
                </div>
              </div>
              <div class="flex items-center gap-1.5 shrink-0">
                <span class="text-[9px] font-semibold px-2 py-0.5 rounded-full" style="background:rgba(34,197,94,.12);color:#4ade80;border:1px solid rgba(34,197,94,.25);">● Online</span>
                <span class="text-[9px] hidden sm:inline" style="color:var(--gray-dim);"><?= date('H:i') ?></span>
              </div>
            </div>

            <!-- Conteúdo do dashboard -->
            <div class="hero-dash-body p-3" style="color:#c8d4e8;">
              <!-- KPIs -->
              <div class="grid grid-cols-2 gap-2 mb-3">
                <div class="hero-dash-kpi">
                  <span style="color:var(--gray);font-size:9px;text-transform:uppercase;letter-spacing:.04em;">Consumo (mês)</span>
                  <strong class="syne" style="color:#00d4ff;">6,92 m³</strong>
                </div>
                <div class="hero-dash-kpi">
                  <span style="color:var(--gray);font-size:9px;text-transform:uppercase;letter-spacing:.04em;">Autonomia</span>
                  <strong class="syne" style="color:#a5e9ff;">38 h</strong>
                </div>
                <div class="hero-dash-kpi">
                  <span style="color:var(--gray);font-size:9px;text-transform:uppercase;letter-spacing:.04em;">Alertas hoje</span>
                  <strong class="syne" style="color:#22c55e;">0</strong>
                </div>
                <div class="hero-dash-kpi">
                  <span style="color:var(--gray);font-size:9px;text-transform:uppercase;letter-spacing:.04em;">Rede</span>
                  <strong class="syne" style="color:#4ade80;">OK</strong>
                </div>
              </div>

              <!-- Níveis (barras + %) -->
              <p class="text-[9px] font-semibold uppercase tracking-wider mb-2" style="color:var(--gray);">Reservatórios</p>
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
              <div class="hero-dash-chart-block rounded-lg px-2 py-2 mb-2.5" style="background:rgba(0,0,0,.18);border:1px solid rgba(0,212,255,.1);">
                <div class="flex justify-between items-center mb-1">
                  <span class="text-[9px] font-semibold uppercase tracking-wider" style="color:var(--gray);">Consumo · 7 dias</span>
                  <span class="text-[9px]" style="color:var(--gray-muted);">m³ / dia</span>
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
              <p class="text-[9px] font-semibold uppercase tracking-wider mb-1" style="color:var(--gray);">Bombas de recalque</p>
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
                  <span style="color:var(--gray-muted);font-size:7px;">2h 14m</span>
                </div>
                <div class="hero-bomba-tile">
                  <svg width="36" height="28" viewBox="0 0 56 42" fill="none" aria-hidden="true" style="opacity:.85;">
                    <path d="M4 9Q4 5 8 5L38 5Q42 5 42 9L42 31Q42 35 38 35L8 35Q4 35 4 31Z" fill="#07101e" stroke="rgba(255,255,255,.12)" stroke-width="1.1"/>
                    <g><circle cx="20" cy="20" r="9" fill="none" stroke="rgba(255,255,255,.15)" stroke-width="1.3"/></g>
                    <rect x="33" y="7" width="13" height="26" rx="3" fill="#050d18" stroke="rgba(255,255,255,.12)" stroke-width="1"/>
                  </svg>
                  <span style="color:#e8eef8;font-size:9px;font-weight:700;">Bomba 02</span>
                  <span style="color:#9ca3af;font-size:8px;font-weight:700;">Desligada</span>
                  <span style="color:var(--gray-muted);font-size:7px;">—</span>
                </div>
                <div class="hero-bomba-tile" style="opacity:.45;border-style:dashed;">
                  <svg width="36" height="28" viewBox="0 0 56 42" fill="none" aria-hidden="true">
                    <path d="M4 9Q4 5 8 5L38 5Q42 5 42 9L42 31Q42 35 38 35L8 35Q4 35 4 31Z" fill="#07101e" stroke="rgba(255,255,255,.1)" stroke-width="1.1"/>
                    <g><circle cx="20" cy="20" r="9" fill="none" stroke="rgba(255,255,255,.1)" stroke-width="1.3"/></g>
                    <rect x="33" y="7" width="13" height="26" rx="3" fill="#050d18" stroke="rgba(255,255,255,.08)" stroke-width="1"/>
                  </svg>
                  <span style="color:var(--gray);font-size:9px;font-weight:700;">Bomba 03</span>
                  <span style="color:var(--gray-muted);font-size:8px;font-weight:600;">Desabilitada</span>
                  <span style="color:var(--gray-dim);font-size:7px;">Kit opcional</span>
                </div>
              </div>

              <p class="text-center text-[9px] mt-2.5" style="color:var(--gray-dim);">Última atualização · há 12 s</p>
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
              <p class="text-xs" style="color:var(--gray);">Nível baixo detectado</p>
            </div>
          </div>
          <div class="hero-toast-card">
            <div class="w-8 h-8 rounded-full flex items-center justify-center shrink-0" style="background:rgba(0,212,255,.15);color:#00d4ff;">
              <?= svg_icon('chart-bar', 'w-4 h-4') ?>
            </div>
            <div>
              <p class="text-xs font-semibold text-white">Relatório gerado</p>
              <p class="text-xs" style="color:var(--gray);">Mensal · <?php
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
    <span class="text-xs tracking-widest uppercase" style="color:var(--gray);">Saiba mais</span>
    <div class="w-px h-8" style="background:linear-gradient(to bottom,var(--gray),transparent);"></div>
  </div>
</section>
