<?php
/**
 * Landing — secção Planos (grelha de preços).
 * Requer: $plans; helpers section_badge(), plan_item(), wa_link().
 */
?>
<!-- ══════════════════════ PLANOS ══════════════════════ -->
<section id="planos" class="py-28 relative" style="background:var(--navy);">
  <div class="max-w-7xl mx-auto px-6">
    <div class="text-center mb-16 reveal">
      <?= section_badge('Planos') ?>
      <h2 class="syne font-extrabold mb-4" style="font-size:clamp(1.8rem,4vw,3rem);">
        Do básico ao <span style="color:var(--cyan);">completo</span>
      </h2>
      <p class="text-lg" style="color:#8899bb;">Escolha o plano ideal para o seu condomínio</p>
    </div>

    <div class="grid md:grid-cols-3 gap-6 pt-8 items-start">
      <?php foreach ($plans as $plan): ?>
      <div class="rounded-2xl p-8 card-hover flex flex-col <?= $plan['featured'] ? 'plan-featured reveal' : 'reveal' ?>"
           style="<?= !$plan['featured'] ? 'background:var(--navy-mid);border:1px solid rgba(0,212,255,.15);' : '' ?> position:relative;">

        <?php if ($plan['featured']): ?>
          <!-- Mais Popular pill no topo -->
          <div class="absolute -top-4 left-1/2 -translate-x-1/2" style="z-index:2">
            <span class="px-4 py-1 rounded-full text-xs font-bold syne" style="background:linear-gradient(135deg,#00d4ff,#1a5cad);color:white;white-space:nowrap;">⭐ MAIS POPULAR</span>
          </div>
        <?php endif; ?>

        <?php if (!empty($plan['champion'])): ?>
          <!-- Faixa "Campeão de Vendas" — cantoneira superior direita (wrapper clip) -->
          <div style="position:absolute;top:0;right:0;width:110px;height:110px;overflow:hidden;border-radius:0 1rem 0 0;pointer-events:none;z-index:1;">
            <div style="position:absolute;top:22px;right:-26px;transform:rotate(45deg);background:linear-gradient(135deg,#f59e0b,#d97706);color:#1a1000;font-size:.52rem;font-weight:900;letter-spacing:.07em;padding:.25rem 2.6rem;box-shadow:0 2px 8px rgba(245,158,11,.35);white-space:nowrap;">
              🏆 CAMPEÃO DE VENDAS
            </div>
          </div>
        <?php endif; ?>

        <div class="mb-6" style="<?= $plan['featured'] ? 'padding-top:.5rem' : '' ?>">
          <span class="text-xs font-semibold tracking-widest uppercase px-3 py-1 rounded-full"
                style="background:<?= $plan['featured'] ? 'rgba(0,212,255,.15);color:var(--cyan)' : 'rgba(136,153,187,.1);color:#8899bb' ?>;">
            <?= htmlspecialchars($plan['badge']) ?>
          </span>
          <h3 class="syne font-extrabold text-3xl mt-4 mb-1"><?= htmlspecialchars($plan['name']) ?></h3>
          <p class="text-sm" style="color:#8899bb;"><?= htmlspecialchars($plan['desc']) ?></p>
        </div>
        <div class="mb-6">
          <span class="text-4xl syne font-extrabold" <?= $plan['featured'] ? 'style="color:var(--cyan);"' : '' ?>>
            <?= htmlspecialchars($plan['price']) ?>
          </span>
          <?php if ($plan['price_unit']): ?>
            <span class="text-sm" style="color:#8899bb;"> <?= htmlspecialchars($plan['price_unit']) ?></span>
          <?php endif; ?>
          <div class="mt-2 text-sm" style="color:#8899bb;"><?= htmlspecialchars($plan['note']) ?></div>
          <?php if (!empty($plan['offer'])): ?>
          <div class="mt-2 text-sm font-semibold" style="color:#22c55e;"><?= $plan['offer'] ?></div>
          <?php endif; ?>
        </div>
        <div class="section-divider mb-6"></div>
        <ul class="space-y-3 mb-8 flex-1">
          <?php foreach ($plan['items_ok'] as $item): echo plan_item($item, true); endforeach; ?>
          <?php foreach ($plan['items_no'] as $item): echo plan_item($item, false); endforeach; ?>
        </ul>
        <a href="<?= wa_link($plan['wa_msg']) ?>" target="_blank" rel="noopener noreferrer"
           class="block text-center py-3 rounded-xl font-semibold text-sm transition-all mt-auto"
           style="<?= $plan['featured']
              ? 'background:linear-gradient(135deg,#00d4ff,#1a5cad);color:white;box-shadow:0 8px 24px rgba(0,212,255,.3);'
              : 'border:1px solid rgba(0,212,255,.3);color:var(--cyan);' ?>">
          Solicitar Orçamento
        </a>
      </div>
      <?php endforeach; ?>
    </div>

    <p class="text-center text-sm mt-8 reveal" style="color:#8899bb;">
      * Preços por kit/reservatório. Condomínios com múltiplos reservatórios precisam de múltiplos kits.
      <a href="<?= wa_link() ?>" class="underline" style="color:var(--cyan);">Fale conosco</a> para um orçamento personalizado.
    </p>
  </div>
</section>
