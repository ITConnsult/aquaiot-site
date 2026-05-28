<?php
/**
 * Landing — secção Planos (individualização em destaque + grelha de kits).
 * Requer: $plans; helpers section_badge(), plan_item(), wa_link().
 */
$plan_indiv = null;
$plans_kits = [];
foreach ($plans as $p) {
    if (!empty($p['is_new'])) {
        $plan_indiv = $p;
    } else {
        $plans_kits[] = $p;
    }
}

/**
 * @param array<string, mixed> $plan
 */
function landing_plan_cta_style(array $plan, bool $isNew): string
{
    if (!empty($plan['featured'])) {
        return 'background:linear-gradient(135deg,#00d4ff,#1a5cad);color:white;box-shadow:0 8px 24px rgba(0,212,255,.3);';
    }
    if ($isNew) {
        return 'background:linear-gradient(135deg,#22c55e,#1a5cad);color:white;box-shadow:0 8px 24px rgba(34,197,94,.25);';
    }
    return 'border:1px solid rgba(0,212,255,.3);color:var(--cyan);';
}

/**
 * @param array<string, mixed> $plan
 */
function landing_plan_items_no(array $plan, int $max = 4): array
{
    $items = $plan['items_no'] ?? [];
    return [
        'show' => array_slice($items, 0, $max),
        'more' => max(0, count($items) - $max),
    ];
}
?>
<!-- ══════════════════════ PLANOS ══════════════════════ -->
<section id="planos" class="py-28 relative" style="background:var(--navy);">
  <div class="max-w-7xl mx-auto px-6">
    <div class="text-center mb-14 reveal">
      <?= section_badge('Planos') ?>
      <h2 class="syne font-extrabold mb-4" style="font-size:clamp(1.8rem,4vw,3rem);">
        Telemetria, individualização e <span style="color:var(--cyan);">pacote completo</span>
      </h2>
      <p class="text-lg max-w-2xl mx-auto" style="color:var(--gray);">
        Kits de monitoramento de reservatórios e bombas, ou projeto de consumo por apartamento com app em tempo real.
      </p>
    </div>

    <?php if ($plan_indiv): ?>
    <article class="plan-card plan-card--indiv reveal mb-12">
      <div class="plan-card--indiv__inner">
        <div class="plan-card--indiv__intro">
          <span class="plan-badge plan-badge--new"><?= htmlspecialchars($plan_indiv['badge']) ?></span>
          <h3 class="syne font-extrabold plan-card--indiv__title"><?= htmlspecialchars($plan_indiv['name']) ?></h3>
          <p class="plan-card--indiv__desc"><?= htmlspecialchars($plan_indiv['desc']) ?></p>
          <div class="plan-price-block">
            <span class="syne font-extrabold plan-price"><?= htmlspecialchars($plan_indiv['price']) ?></span>
            <?php if (!empty($plan_indiv['price_unit'])): ?>
              <span class="plan-price-unit"><?= htmlspecialchars($plan_indiv['price_unit']) ?></span>
            <?php endif; ?>
            <p class="plan-note"><?= htmlspecialchars($plan_indiv['note']) ?></p>
          </div>
          <a href="<?= wa_link($plan_indiv['wa_msg']) ?>" target="_blank" rel="noopener noreferrer"
             class="plan-cta plan-cta--solid plan-cta--green" data-track="cta_plano_individualizacao">
            Solicitar orçamento
          </a>
          <p class="plan-card--indiv__footnote">Serviço dedicado — complementa (não substitui) os kits de reservatório e bombas.</p>
        </div>
        <div class="plan-card--indiv__features">
          <p class="plan-features-label">O que inclui</p>
          <ul class="plan-features-grid">
            <?php foreach ($plan_indiv['items_ok'] as $item): echo plan_item($item, true); endforeach; ?>
          </ul>
        </div>
      </div>
    </article>
    <?php endif; ?>

    <h3 class="plans-kits-heading syne font-bold text-center mb-8 reveal">Kits de telemetria</h3>

    <div class="plans-kits-grid">
      <?php foreach ($plans_kits as $plan):
        $isFeatured = !empty($plan['featured']);
        $itemsNo = landing_plan_items_no($plan);
      ?>
      <article class="plan-card <?= $isFeatured ? 'plan-card--featured reveal' : 'reveal' ?>">
        <?php if ($isFeatured): ?>
          <span class="plan-popular-pill">⭐ Mais popular</span>
        <?php endif; ?>

        <?php if (!empty($plan['champion'])): ?>
          <div class="plan-champion-corner" aria-hidden="true">
            <span>🏆 Campeão de vendas</span>
          </div>
        <?php endif; ?>

        <div class="plan-card__head">
          <span class="plan-badge"><?= htmlspecialchars($plan['badge']) ?></span>
          <h3 class="syne font-extrabold plan-card__title"><?= htmlspecialchars($plan['name']) ?></h3>
          <p class="plan-card__desc"><?= htmlspecialchars($plan['desc']) ?></p>
        </div>

        <div class="plan-price-block">
          <span class="syne font-extrabold plan-price<?= $isFeatured ? ' plan-price--cyan' : '' ?>"><?= htmlspecialchars($plan['price']) ?></span>
          <?php if (!empty($plan['price_unit'])): ?>
            <span class="plan-price-unit"><?= htmlspecialchars($plan['price_unit']) ?></span>
          <?php endif; ?>
          <p class="plan-note"><?= htmlspecialchars($plan['note']) ?></p>
        </div>

        <div class="section-divider plan-card__divider"></div>

        <ul class="plan-items plan-items--ok">
          <?php foreach ($plan['items_ok'] as $item): echo plan_item($item, true); endforeach; ?>
        </ul>
        <?php if ($itemsNo['show']): ?>
        <ul class="plan-items plan-items--no">
          <?php foreach ($itemsNo['show'] as $item): echo plan_item($item, false); endforeach; ?>
          <?php if ($itemsNo['more'] > 0): ?>
            <li class="plan-items-more text-sm" style="color:var(--gray-muted);padding-left:1.75rem;">
              + <?= (int)$itemsNo['more'] ?> recurso<?= $itemsNo['more'] > 1 ? 's' : '' ?> nos planos superiores
            </li>
          <?php endif; ?>
        </ul>
        <?php endif; ?>

        <a href="<?= wa_link($plan['wa_msg']) ?>" target="_blank" rel="noopener noreferrer"
           class="plan-cta<?= $isFeatured ? ' plan-cta--solid' : ' plan-cta--outline' ?>"
           style="<?= landing_plan_cta_style($plan, false) ?>" data-track="cta_plano_<?= htmlspecialchars(preg_replace('/\W+/', '_', strtolower($plan['name'])), ENT_QUOTES, 'UTF-8') ?>">
          Solicitar orçamento
        </a>
      </article>
      <?php endforeach; ?>
    </div>

    <p class="text-center text-sm mt-10 reveal max-w-3xl mx-auto" style="color:var(--gray);line-height:1.6;">
      * Kits de telemetria: preço por reservatório (múltiplos reservatórios = múltiplos kits).
      Individualização: orçamento por unidade (medidores, gateway e instalação).
      <a href="<?= wa_link() ?>" class="underline" style="color:var(--cyan);">Fale conosco</a> para um projeto personalizado
      ou <a href="#individualizacao" class="underline" style="color:var(--cyan);">saiba mais sobre consumo por apartamento</a>.
    </p>
  </div>
</section>
