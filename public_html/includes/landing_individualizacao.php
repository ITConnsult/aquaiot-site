<?php
/**
 * Landing — Individualização de consumo de água + app em tempo real.
 * Requer: section_badge(), wa_link(), svg_icon() (helpers).
 */
$wa_indiv = wa_link(urlencode(
    'Olá! Gostaria de um orçamento de individualização de consumo de água com monitoramento em tempo real para meu condomínio.'
));
?>
<!-- ══════════════════════ INDIVIDUALIZAÇÃO ══════════════════════ -->
<section id="individualizacao" class="py-28 relative overflow-hidden" style="background:var(--navy-mid);">
  <div class="absolute w-[28rem] h-[28rem] rounded-full pointer-events-none hidden lg:block"
       style="background:radial-gradient(circle,rgba(0,212,255,.12) 0%,transparent 70%);top:-8rem;right:-6rem;"></div>

  <div class="max-w-7xl mx-auto px-6 relative z-10">
    <div class="text-center mb-14 reveal">
      <span class="inline-block text-xs font-bold px-3 py-1 rounded-full mb-4 badge-glow"
            style="background:rgba(34,197,94,.12);color:#4ade80;border:1px solid rgba(34,197,94,.3);">
        NOVO SERVIÇO
      </span>
      <?= section_badge('Individualização de consumo') ?>
      <h2 class="syne font-extrabold mb-4" style="font-size:clamp(1.8rem,4vw,3rem);">
        Cada unidade com <span style="color:var(--cyan);">consumo real</span><br class="hidden sm:block">
        e monitoramento no aplicativo
      </h2>
      <p class="text-lg max-w-3xl mx-auto" style="color:var(--gray);">
        Quando o condomínio só tem um hidrômetro na rua, o rateio por fração ideal gera conflito.
        Instalamos medição por apartamento, leitura integrada à plataforma AquaIOT e
        <strong style="color:#c8d4e8;">acompanhamento em tempo real pelo app</strong> — para síndico, administradora e gestão.
      </p>
    </div>

    <div class="grid lg:grid-cols-2 gap-10 items-center mb-16">
      <div class="rounded-2xl p-8 reveal-left" style="background:rgba(239,68,68,.05);border:1px solid rgba(239,68,68,.2);">
        <h3 class="syne font-bold text-lg text-red-400 mb-5">Hoje — sem medição individual</h3>
        <ul class="space-y-3">
          <?php foreach ([
            'Rateio por fração ideal, sem refletir o uso real',
            'Conflitos em assembleia e reclamações entre moradores',
            'Vazamentos internos difíceis de localizar',
            'Sem histórico digital confiável para prestação de contas',
          ] as $item): ?>
          <li class="flex items-start gap-3 text-sm text-gray-300">
            <span class="mt-0.5 w-5 h-5 flex-shrink-0 rounded-full flex items-center justify-center" style="background:rgba(239,68,68,.15);">
              <svg class="w-3 h-3 text-red-400" fill="currentColor" viewBox="0 0 20 20"><path d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"/></svg>
            </span>
            <?= htmlspecialchars($item) ?>
          </li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div class="rounded-2xl p-8 reveal-right" style="background:rgba(0,212,255,.06);border:1px solid rgba(0,212,255,.25);">
        <h3 class="syne font-bold text-lg mb-5" style="color:var(--cyan);">Com AquaIOT — individualização</h3>
        <ul class="space-y-3">
          <?php foreach ([
            'Medidor de água fria em cada unidade, com leitura remota',
            'App e plataforma web com consumo atualizado em tempo real',
            'Rateio da fatura proporcional ao volume medido por apartamento',
            'Alertas de consumo atípico e relatórios para assembleia',
            'Mesmo ecossistema do monitoramento de reservatórios e bombas',
          ] as $item): ?>
          <li class="flex items-start gap-3 text-sm text-gray-300">
            <span class="mt-0.5 w-5 h-5 flex-shrink-0 rounded-full flex items-center justify-center" style="background:rgba(0,212,255,.15);">
              <svg class="w-3 h-3" style="color:var(--cyan);" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
            </span>
            <?= htmlspecialchars($item) ?>
          </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-12">
      <?php
      $pilares = [
        [
          'title' => 'Medição por unidade',
          'desc'  => 'Dimensionamento por torres e apartamentos, com gateway de concentração na área comum.',
          'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>',
        ],
        [
          'title' => 'App em tempo real',
          'desc'  => 'Leituras, histórico e alertas no celular (PWA). Síndico e administradora acompanham de qualquer lugar.',
          'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>',
        ],
        [
          'title' => 'Rateio transparente',
          'desc'  => 'Base técnica para cobrança justa, regras claras em assembleia e menos disputas entre moradores.',
          'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>',
        ],
        [
          'title' => 'Projeto completo',
          'desc'  => 'Levantamento, instalação, validação, treinamento e monitoramento mensal na nuvem AquaIOT.',
          'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>',
        ],
      ];
      foreach ($pilares as $i => $p):
        $delay = $i * 80;
      ?>
      <div class="rounded-2xl p-6 card-hover reveal" data-delay="<?= $delay ?>"
           style="background:var(--navy);border:1px solid rgba(0,212,255,.15);">
        <div class="w-11 h-11 rounded-xl flex items-center justify-center mb-4" style="background:rgba(0,212,255,.1);">
          <svg class="w-6 h-6" style="color:var(--cyan);" fill="none" stroke="currentColor" viewBox="0 0 24 24"><?= $p['icon'] ?></svg>
        </div>
        <h3 class="syne font-bold mb-2 text-base"><?= htmlspecialchars($p['title']) ?></h3>
        <p class="text-sm" style="color:var(--gray);"><?= htmlspecialchars($p['desc']) ?></p>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="rounded-2xl p-8 md:p-10 text-center reveal"
         style="background:linear-gradient(135deg,rgba(0,212,255,.08),rgba(26,92,173,.12));border:1px solid rgba(0,212,255,.25);">
      <p class="text-sm mb-6 max-w-2xl mx-auto" style="color:var(--gray);">
        Ideal para condomínios que querem encerrar o debate do rateio com dados reais — mesmo mantendo um único hidrômetro junto à concessionária.
      </p>
      <div class="flex flex-wrap justify-center gap-4">
        <a href="<?= $wa_indiv ?>" target="_blank" rel="noopener noreferrer"
           class="btn-primary inline-flex items-center gap-2" data-track="cta_individualizacao_orcamento">
          <?= svg_icon('whatsapp', 'w-5 h-5') ?> Solicitar orçamento de individualização
        </a>
        <a href="/blog/individualizacao-consumo-agua-hidrometro-unico-condominio/"
           class="btn-outline inline-flex items-center gap-2" data-track="cta_individualizacao_blog">
          Saiba mais no blog
        </a>
      </div>
    </div>
  </div>
</section>
