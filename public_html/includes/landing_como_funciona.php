<?php
/**
 * Landing — secção Como Funciona (passos 1–4).
 * Requer: section_badge() (helpers).
 */
?>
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
          <h3 class="syne font-bold text-lg mb-3"><?= htmlspecialchars($s['title']) ?></h3>
          <p class="text-sm" style="color:var(--gray);"><?= htmlspecialchars($s['desc']) ?></p>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
