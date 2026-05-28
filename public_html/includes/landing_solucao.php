<?php
/**
 * Landing — secção Solução (contraste problema/solução + grelha de features).
 * Requer: $features; helpers: section_badge(), svg_icon().
 */
?>
<!-- ══════════════════════ SOLUÇÃO ══════════════════════ -->
<section id="solucao" class="py-28 relative" style="background:var(--navy);">
  <div class="max-w-7xl mx-auto px-6">
    <div class="text-center mb-16 reveal">
      <?= section_badge('Nossa Solução') ?>
      <h2 class="syne font-extrabold mb-4" style="font-size:clamp(1.8rem,4vw,3rem);">
        Você ainda depende de <span style="color:var(--cyan);">boias analógicas?</span>
      </h2>
      <p class="text-lg max-w-2xl mx-auto" style="color:var(--gray);">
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
            'Individualização de consumo por unidade com app em tempo real',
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
        <p class="text-sm" style="color:var(--gray);"><?= htmlspecialchars($f['desc']) ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
