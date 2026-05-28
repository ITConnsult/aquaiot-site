<?php
/**
 * Landing — faixa Segurança / confiança (ANATEL + bullets).
 */
?>
<!-- ══════════════════════ SEGURANÇA ══════════════════════ -->
<div class="py-12" style="background:var(--navy);border-top:1px solid rgba(0,212,255,.07);border-bottom:1px solid rgba(0,212,255,.07);">
  <div class="max-w-7xl mx-auto px-6">
    <p class="text-center text-xs font-bold tracking-widest uppercase mb-8" style="color:var(--gray);">Segurança · Privacidade · Confiabilidade</p>
    <div class="flex flex-wrap justify-center items-center gap-8 md:gap-12">

      <!-- Selo ANATEL em destaque -->
      <div class="flex items-center gap-2 text-sm font-semibold trust-badge" style="color:var(--cyan);">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
        </svg>
        <span>Selo ANATEL</span>
      </div>

      <div class="w-px h-6 hidden md:block" style="background:rgba(0,212,255,.2);"></div>

      <?php foreach ([
        ['🔒', 'Dados criptografados em trânsito e em repouso'],
        ['👥', 'Multi-usuário com níveis de acesso distintos'],
        ['☁️', 'Nuvem com backup automático de histórico'],
        ['📋', 'Histórico auditável e rastreável completo'],
        ['⚡', 'Proteção ativa contra surtos elétricos'],
        ['🛡️', 'Detecção de anomalias em tempo real'],
      ] as [$ico, $txt]): ?>
      <div class="flex items-center gap-2 text-sm trust-badge" style="color:var(--gray);">
        <span class="text-xl"><?= $ico ?></span>
        <span><?= htmlspecialchars($txt) ?></span>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>
