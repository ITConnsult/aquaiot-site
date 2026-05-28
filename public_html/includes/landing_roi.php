<?php
/**
 * Landing — secção ROI (custos de não ter monitorização).
 * Requer: section_badge(), wa_link(), svg_icon() (helpers).
 */
?>
<!-- ══════════════════════ ROI ══════════════════════ -->
<section class="py-24" style="background:var(--navy);">
  <div class="max-w-7xl mx-auto px-6">
    <div class="text-center mb-14 reveal">
      <?= section_badge('Retorno sobre Investimento') ?>
      <h2 class="syne font-extrabold mb-4" style="font-size:clamp(1.8rem,4vw,3rem);">
        Quanto custa <span style="color:#ef4444;">não ter</span> o AquaIOT?
      </h2>
      <p class="text-lg max-w-2xl mx-auto" style="color:var(--gray);">
        Um único evento evitável já paga o sistema inteiro. Veja os números reais.
      </p>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
      <div class="rounded-2xl p-7 reveal-left roi-card" style="background:rgba(239,68,68,.04);border:1px solid rgba(239,68,68,.18);">
        <div class="text-4xl mb-4">🔧</div>
        <h3 class="syne font-bold text-lg mb-1">Manutenção corretiva de bomba</h3>
        <div class="text-3xl syne font-extrabold mb-1" style="color:#ef4444;">R$ 800 – 3.500</div>
        <p class="text-xs mb-4" style="color:var(--gray);">por evento de quebra ou falha</p>
        <p class="text-sm leading-relaxed" style="color:var(--gray);">Detecção tardia multiplica o custo do reparo e pode deixar moradores sem água por dias, gerando reclamações e multas.</p>
      </div>
      <div class="rounded-2xl p-7 reveal roi-card" style="background:rgba(239,68,68,.04);border:1px solid rgba(239,68,68,.18);">
        <div class="text-4xl mb-4">💧</div>
        <h3 class="syne font-bold text-lg mb-1">Transbordamento e desperdício</h3>
        <div class="text-3xl syne font-extrabold mb-1" style="color:#ef4444;">até R$ 140/mês</div>
        <p class="text-xs mb-4" style="color:var(--gray);">em água desperdiçada sem alertas de nível</p>
        <p class="text-sm leading-relaxed" style="color:var(--gray);">Sem monitoramento, reservatórios transbordam sistematicamente — elevando a conta d'água e comprometendo a sustentabilidade do condomínio.</p>
      </div>
      <div class="rounded-2xl p-7 reveal roi-card" style="background:rgba(239,68,68,.04);border:1px solid rgba(239,68,68,.18);">
        <div class="text-4xl mb-4">📄</div>
        <h3 class="syne font-bold text-lg mb-1">Divergências na fatura</h3>
        <div class="text-3xl syne font-extrabold mb-1" style="color:#ef4444;">R$ 50 – 200/mês</div>
        <p class="text-xs mb-4" style="color:var(--gray);">em cobranças incorretas não identificadas</p>
        <p class="text-sm leading-relaxed" style="color:var(--gray);">Sem dados precisos de consumo, erros de leitura e cobranças incorretas da concessionária passam despercebidos por meses ou anos.</p>
      </div>
      <div class="rounded-2xl p-7 reveal-right roi-card" style="background:rgba(239,68,68,.04);border:1px solid rgba(239,68,68,.18);">
        <div class="text-4xl mb-4">🚿</div>
        <h3 class="syne font-bold text-lg mb-1">Falta d'água sem aviso prévio</h3>
        <div class="text-3xl syne font-extrabold mb-1" style="color:#ef4444;">horas de crise</div>
        <p class="text-xs mb-4" style="color:var(--gray);">por falta de visibilidade da autonomia hídrica</p>
        <p class="text-sm leading-relaxed" style="color:var(--gray);">Sem saber quantas horas de água restam, o síndico não consegue agir preventivamente — e a surpresa vira reclamação de 100% dos moradores.</p>
      </div>
    </div>

    <div class="rounded-2xl p-8 text-center reveal" style="background:linear-gradient(135deg,rgba(0,212,255,.07),rgba(26,92,173,.07));border:1px solid rgba(0,212,255,.2);">
      <p class="syne font-extrabold text-xl md:text-2xl mb-3">
        Apenas <span style="color:var(--cyan);">1 manutenção emergencial evitada</span> já paga o AquaIOT por mais de 1 ano.
      </p>
      <p class="text-sm mb-6" style="color:var(--gray);">Gestão preventiva não é custo — é economia comprovada e contínua.</p>
      <a href="<?= wa_link(urlencode('Olá! Quero calcular quanto o AquaIOT pode economizar no meu condomínio.')) ?>"
         target="_blank" rel="noopener noreferrer" class="btn-primary">
        <?= svg_icon('whatsapp', 'w-5 h-5') ?>
        Calcular minha economia
      </a>
    </div>
  </div>
</section>
