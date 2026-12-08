<?php
/**
 * Landing — CTA final (WhatsApp + e-mail).
 * Requer: PHONE_DISPLAY, EMAIL_CONTACT; section_badge(), wa_link(), svg_icon().
 */
?>
<!-- ══════════════════════ CTA FINAL ══════════════════════ -->
<section class="py-24 relative overflow-hidden" style="background:var(--navy);">
  <div class="hero-orb w-96 h-96" style="background:rgba(0,212,255,.1);top:-50px;right:-80px;"></div>
  <div class="hero-orb w-64 h-64" style="background:rgba(26,92,173,.15);bottom:-30px;left:-40px;"></div>

  <div class="max-w-4xl mx-auto px-6 text-center relative z-10 reveal">
    <?= section_badge('Pronto para modernizar?') ?>
    <h2 class="syne font-extrabold mb-6" style="font-size:clamp(2rem,5vw,3.5rem);">
      Transforme a gestão de água<br>do seu condomínio <span style="color:var(--cyan);">hoje</span>
    </h2>
    <p class="text-lg mb-10 max-w-2xl mx-auto" style="color:var(--gray);">
      Fale com nossos especialistas e receba um orçamento personalizado em menos de 24 horas.
    </p>
    <div class="flex flex-col sm:flex-row gap-4 justify-center" style="flex-wrap:wrap">
      <a href="/orcamento/" class="btn-primary" style="white-space:nowrap" data-track="cta_final_orcamento">Orçamento em 1 minuto</a>
      <a href="<?= wa_link() ?>" target="_blank" rel="noopener noreferrer" class="btn-outline" style="white-space:nowrap">
        <?= svg_icon('whatsapp', 'w-5 h-5') ?>
        <?= PHONE_DISPLAY ?> · WhatsApp
      </a>
      <a href="mailto:<?= EMAIL_CONTACT ?>" class="btn-outline" style="white-space:nowrap">
        <?= svg_icon('mail', 'w-5 h-5') ?>
        <?= EMAIL_CONTACT ?>
      </a>
    </div>
  </div>
</section>
