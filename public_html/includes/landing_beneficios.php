<?php
/**
 * Landing — secção Benefícios.
 * Requer: $benefits; section_badge() (helpers).
 */
?>
<!-- ══════════════════════ BENEFÍCIOS ══════════════════════ -->
<section id="beneficios" class="py-28" style="background:var(--navy-mid);">
  <div class="max-w-7xl mx-auto px-6">
    <div class="text-center mb-16 reveal">
      <?= section_badge('Benefícios') ?>
      <h2 class="syne font-extrabold" style="font-size:clamp(1.8rem,4vw,3rem);">
        Quem usa <span style="color:var(--cyan);">AquaIOT</span> não volta atrás
      </h2>
    </div>
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php foreach ($benefits as $b): ?>
      <div class="rounded-2xl p-7 card-hover reveal" style="background:rgba(0,212,255,.04);border:1px solid rgba(0,212,255,.1);">
        <div class="text-4xl mb-4"><?= $b['emoji'] ?></div>
        <h3 class="syne font-bold text-lg mb-2"><?= htmlspecialchars($b['title']) ?></h3>
        <p class="text-sm leading-relaxed" style="color:var(--gray);"><?= htmlspecialchars($b['desc']) ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
