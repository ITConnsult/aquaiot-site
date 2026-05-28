<?php
/**
 * Landing — secção Sobre (equipa + cartões).
 * Requer: $team; section_badge().
 */
?>
<!-- ══════════════════════ SOBRE ══════════════════════ -->
<section id="sobre" class="py-28 relative" style="background:var(--navy);">
  <div class="max-w-7xl mx-auto px-6">
    <div class="grid lg:grid-cols-2 gap-16 items-center">
      <div class="reveal-left">
        <?= section_badge('Sobre a AquaIOT') ?>
        <h2 class="syne font-extrabold mb-6" style="font-size:clamp(1.8rem,4vw,2.5rem);">
          Inovação, Precisão<br>e <span style="color:var(--cyan);">Sustentabilidade</span>
        </h2>
        <p class="text-base leading-relaxed mb-6" style="color:var(--gray);">
          A AquaIOT é uma empresa inovadora dedicada ao desenvolvimento de soluções tecnológicas que facilitam o
          controle de processos de monitoramento em condomínios, empreendimentos comerciais e industriais.
        </p>
        <p class="text-base leading-relaxed mb-8" style="color:var(--gray);">
          Nosso objetivo é integrar novas tecnologias aos variados processos de monitoramento, incluindo
          reservatórios superiores e inferiores e suas bombas, permitindo a identificação rápida e econômica
          de eventuais falhas.
        </p>
        <div class="flex flex-wrap items-center gap-6">
          <?php foreach ($team as $i => $member): ?>
            <?php if ($i > 0): ?><div class="w-px h-10" style="background:rgba(255,255,255,.1);"></div><?php endif; ?>
            <div>
              <p class="font-semibold"><?= htmlspecialchars($member['name']) ?></p>
              <p class="text-sm" style="color:var(--gray);"><?= htmlspecialchars($member['role']) ?></p>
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
          <p class="text-sm" style="color:var(--gray);"><?= $c['desc'] ?></p>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
