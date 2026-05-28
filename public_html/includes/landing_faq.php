<?php
/**
 * Landing — FAQ acordeão.
 * Requer: $faq; section_badge(); toggleFaq() em /js/landing.js (carregado por landing_scripts.php).
 */
?>
<!-- ══════════════════════ FAQ ══════════════════════ -->
<section id="faq" class="py-28" style="background:var(--navy-mid);">
  <div class="max-w-3xl mx-auto px-6">
    <div class="text-center mb-16 reveal">
      <?= section_badge('FAQ') ?>
      <h2 class="syne font-extrabold" style="font-size:clamp(1.8rem,4vw,3rem);">
        Perguntas <span style="color:var(--cyan);">frequentes</span>
      </h2>
    </div>

    <div class="space-y-3 reveal">
      <?php foreach ($faq as $i => $item): ?>
      <div class="rounded-2xl overflow-hidden" style="background:var(--navy);border:1px solid rgba(0,212,255,.1);">
        <button class="faq-btn w-full text-left px-6 py-5 flex justify-between items-center"
                onclick="toggleFaq(this)" aria-expanded="false">
          <span class="font-semibold pr-4"><?= htmlspecialchars($item['q']) ?></span>
          <svg class="faq-icon w-5 h-5 flex-shrink-0 transition-transform" style="color:var(--cyan);"
               fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v14M5 12l7 7 7-7"/>
          </svg>
        </button>
        <div class="faq-answer hidden px-6 pb-5">
          <p class="text-sm leading-relaxed" style="color:var(--gray);"><?= htmlspecialchars($item['a']) ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
