<?php
/**
 * Landing — secção IA (destaque análise de faturas).
 * Requer: helpers wa_link(), svg_icon().
 */
?>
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
        <p class="text-base leading-relaxed mb-8" style="color:var(--gray);">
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
            <span class="text-sm font-semibold" style="color:var(--gray);">&#129504; Análise IA · Fev/2025</span>
            <span class="px-3 py-1 rounded-full text-xs font-bold" style="background:rgba(34,197,94,.15);color:#22c55e;border:1px solid rgba(34,197,94,.3);">● Risco Baixo</span>
          </div>
          <p class="text-sm leading-relaxed mb-5" style="color:#c0ccdd;">
            Consumo da fatura <strong>(42 m³)</strong> está
            <strong style="color:var(--cyan);">5,5% acima</strong> dos dados do sensor <strong>(39,8 m³)</strong>.
            Recomendo verificar a leitura do hidrômetro da concessionária.
          </p>
          <div class="grid grid-cols-2 gap-3 mb-5">
            <div class="rounded-xl p-4 text-center" style="background:rgba(0,212,255,.05);border:1px solid rgba(0,212,255,.12);">
              <div class="text-2xl syne font-extrabold" style="color:var(--gray);">42 m³</div>
              <div class="text-xs mt-1" style="color:var(--gray);">Cobrado</div>
            </div>
            <div class="rounded-xl p-4 text-center" style="background:rgba(34,197,94,.05);border:1px solid rgba(34,197,94,.12);">
              <div class="text-2xl syne font-extrabold" style="color:#22c55e;">39,8 m³</div>
              <div class="text-xs mt-1" style="color:var(--gray);">Sensor AquaIOT</div>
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
       <!--     <span class="text-xs" style="color:var(--gray);">Powered by Claude AI</span> -->
          </div>
        </div>
      </div>

    </div>
  </div>
</section>
