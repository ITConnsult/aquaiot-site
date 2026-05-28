<?php
/**
 * Landing — faixa de clientes (ticker).
 * Requer: $clients (array de nomes), já desserializado no index.
 */
?>
<!-- ══════════════════════ TICKER ══════════════════════ -->
<div class="py-6 overflow-hidden" style="background:rgba(0,212,255,.05);border-top:1px solid rgba(0,212,255,.1);border-bottom:1px solid rgba(0,212,255,.1);">
  <p class="text-center text-xs font-semibold tracking-widest uppercase mb-4" style="color:rgba(0,212,255,.75);">
    Condomínios que confiam na AquaIOT
  </p>
  <div class="ticker-track flex gap-16 whitespace-nowrap" style="width:max-content;">
    <?php
    // Duplicar para loop contínuo
    $all = array_merge($clients, $clients);
    foreach ($all as $c): ?>
      <span class="text-sm font-semibold" style="color:rgba(136,153,187,.7);">● <?= htmlspecialchars($c) ?></span>
    <?php endforeach; ?>
  </div>
</div>
