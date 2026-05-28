<?php
/**
 * Landing — secção Depoimentos.
 * Requer: $testimonials; section_badge(), render_stars() (helpers).
 */
?>
<!-- ══════════════════════ DEPOIMENTOS ══════════════════════ -->
<section class="py-28" style="background:var(--navy);">
  <div class="max-w-7xl mx-auto px-6">
    <div class="text-center mb-16 reveal">
      <?= section_badge('Depoimentos') ?>
      <h2 class="syne font-extrabold" style="font-size:clamp(1.8rem,4vw,3rem);">
        O que nossos clientes <span style="color:var(--cyan);">dizem</span>
      </h2>
    </div>
    <div class="grid md:grid-cols-3 gap-6">
      <?php foreach ($testimonials as $i => $t):
        $anim = ['reveal-left','reveal','reveal-right'][$i] ?? 'reveal';
      ?>
      <div class="rounded-2xl p-7 card-hover <?= $anim ?>" style="background:var(--navy-mid);border:1px solid rgba(0,212,255,.1);">
        <div class="flex gap-1 mb-4"><?= render_stars($t['stars']) ?></div>
        <p class="text-sm leading-relaxed mb-6" style="color:#c0ccdd;">"<?= htmlspecialchars($t['text']) ?>"</p>
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-full flex items-center justify-center syne font-bold"
               style="background:linear-gradient(135deg,#00d4ff,#1a5cad);"><?= htmlspecialchars($t['initial']) ?></div>
          <div>
            <p class="font-semibold text-sm"><?= htmlspecialchars($t['name']) ?></p>
            <p class="text-xs" style="color:var(--gray);"><?= htmlspecialchars($t['role']) ?></p>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
