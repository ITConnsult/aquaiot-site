<?php
/**
 * Landing (public_html/index.php) — rodapé, CTA móvel, consentimento de cookies e WhatsApp flutuante.
 * Variáveis esperadas no âmbito do index: $privacy_url (helpers/config).
 */
?>
<!-- ══════════════════════ FOOTER ══════════════════════ -->
<footer class="py-12" style="background:var(--navy);border-top:1px solid rgba(0,212,255,.1);">
  <div class="max-w-7xl mx-auto px-6">
    <div class="grid md:grid-cols-3 gap-10 mb-10">
      <div>
        <div class="flex items-center gap-3 mb-4">
          <div class="w-8 h-8"><?= render_logo(32) ?></div>
          <span class="syne font-bold text-lg">AQUA<span style="color:var(--cyan);">IOT</span></span>
        </div>
        <p class="text-sm leading-relaxed" style="color:var(--gray);">
          Inovação, Precisão e Sustentabilidade no monitoramento hídrico de condomínios e edificações inteligentes.
        </p>
        <a href="<?= htmlspecialchars(PLAY_STORE_URL, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener" data-track="footer_google_play" style="display:inline-block;margin-top:1rem;">
          <img src="/image/google-play-badge-pt.png" width="162" height="63" alt="Disponível no Google Play" loading="lazy" style="display:block;height:auto;margin-left:-10px;">
        </a>
        <h2 class="syne font-bold mb-4 text-base" style="color:var(--cyan);margin-top:1.5rem;"><a href="/solucoes/" class="hover:text-white transition-colors">Soluções</a></h2>
        <ul class="space-y-2 text-sm" style="color:var(--gray);">
          <?php
          require_once dirname(__DIR__) . '/public/solucoes/includes/servicos.php';
          foreach (aquaiot_servicos() as $servico): ?>
            <li><a href="/solucoes/<?= htmlspecialchars($servico['slug'], ENT_QUOTES, 'UTF-8') ?>/" class="hover:text-white transition-colors"><?= htmlspecialchars($servico['nome'], ENT_QUOTES, 'UTF-8') ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div>
        <h2 class="syne font-bold mb-4 text-base" style="color:var(--cyan);">Navegação</h2>
        <ul class="space-y-2 text-sm" style="color:var(--gray);">
          <?php foreach ([
            '#individualizacao' => 'Individualização de consumo',
            '#solucao'          => 'Monitoramento e solução',
            '#planos'           => 'Planos e preços',
            '#beneficios'       => 'Benefícios',
            '#contato'          => 'Contato',
            '#ia'               => 'Análise com IA',
            '#sobre'            => 'Sobre a AquaIOT',
            '#faq'              => 'FAQ',
          ] as $href => $label): ?>
            <li><a href="<?= $href ?>" class="hover:text-white transition-colors"><?= $label ?></a></li>
          <?php endforeach; ?>
            <li><a href="/blog/" class="hover:text-white transition-colors">Blog</a></li>
            <li><a href="<?= htmlspecialchars($privacy_url, ENT_QUOTES, 'UTF-8') ?>" class="hover:text-white transition-colors">Política de privacidade</a></li>
        </ul>
      </div>
      <div>
        <h2 class="syne font-bold mb-4 text-base" style="color:var(--cyan);">Contato</h2>
        <ul class="space-y-3 text-sm" style="color:var(--gray);">
          <li class="flex items-center gap-2">
            <?= svg_icon('whatsapp', 'w-4 h-4') ?>
            <a href="<?= wa_link() ?>" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors"><?= PHONE_DISPLAY ?></a>
          </li>
          <li class="flex items-center gap-2">
            <?= svg_icon('mail', 'w-4 h-4') ?>
            <a href="mailto:<?= EMAIL_CONTACT ?>" class="hover:text-white transition-colors"><?= EMAIL_CONTACT ?></a>
          </li>
          <?php if (SOCIAL_INSTAGRAM !== ''): ?>
          <li class="flex items-center gap-2">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>
            <a href="<?= htmlspecialchars(SOCIAL_INSTAGRAM, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener me" class="hover:text-white transition-colors">@aqua.iot</a>
          </li>
          <?php endif; ?>
          <?php if (SOCIAL_LINKEDIN !== ''): ?>
          <li class="flex items-center gap-2">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M4.98 3.5a2.5 2.5 0 11-.02 5 2.5 2.5 0 01.02-5zM3 9h4v12H3zM9 9h3.8v1.7h.1c.5-1 1.8-2 3.7-2 4 0 4.7 2.6 4.7 6V21h-4v-5.3c0-1.3 0-2.9-1.8-2.9s-2 1.4-2 2.8V21H9z"/></svg>
            <a href="<?= htmlspecialchars(SOCIAL_LINKEDIN, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener me" class="hover:text-white transition-colors">LinkedIn</a>
          </li>
          <?php endif; ?>
          <li class="flex items-center gap-2">
            <?= svg_icon('location', 'w-4 h-4') ?>
            <?= COMPANY_CITY ?>
          </li>
        </ul>
      </div>
    </div>
    <div class="section-divider mb-6"></div>
    <div class="flex flex-col md:flex-row justify-between items-center gap-4 text-xs" style="color:var(--gray);">
      <p>© <?= date('Y') ?> <?= SITE_NAME ?> · <?= COMPANY_LEGAL_NAME ?> · CNPJ <?= COMPANY_CNPJ ?> · Todos os direitos reservados</p>
      <p>IOT · Condomínios Inteligentes · Telemetria de Água</p>
    </div>
  </div>
</footer>


<!-- ══════════════════════ CTA FIXA (MOBILE) ══════════════════════ -->
<div id="sticky-cta-bar" class="lg:hidden" role="region" aria-label="Atalhos de contato">
  <div class="max-w-lg mx-auto flex gap-2 items-center">
    <a href="<?= wa_link(urlencode('Olá! Vi o site da AquaIOT e quero falar com um especialista.')) ?>"
       target="_blank" rel="noopener noreferrer"
       class="btn-primary flex-1 text-center !py-3 !text-sm" data-track="cta_sticky_whatsapp">
      <?= svg_icon('whatsapp', 'w-5 h-5') ?> WhatsApp agora
    </a>
    <a href="#planos" class="btn-outline !py-3 !px-4 !text-sm shrink-0" data-track="cta_sticky_planos">Planos</a>
  </div>
</div>

<!-- ══════════════════════ LGPD — COOKIES ══════════════════════ -->
<div id="cookie-consent" role="dialog" aria-labelledby="cookie-title" aria-live="polite">
  <div class="cookie-inner">
    <h2 id="cookie-title" class="text-sm font-semibold mb-2" style="color:var(--white);">Privacidade e cookies</h2>
    <p class="text-xs leading-relaxed mb-3" style="color:var(--gray);">
      Usamos cookies e dados de navegação para medir audiência, melhorar o site e anúncios (quando aplicável), conforme nossa
      <a href="<?= htmlspecialchars($privacy_url, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer"
         class="underline decoration-cyan-500/50 hover:decoration-cyan-400" style="color:var(--cyan);font-weight:600;">política de privacidade</a>.
      Você pode aceitar tudo ou apenas o necessário ao funcionamento do site.
    </p>
    <div class="flex flex-wrap gap-2">
      <button type="button" id="cookie-accept" class="btn-primary !py-2 !px-4 !text-xs">Aceitar</button>
      <button type="button" id="cookie-reject" class="btn-outline !py-2 !px-4 !text-xs" style="border-color:rgba(136,153,187,.4);color:var(--gray);">Somente necessários</button>
      <a href="<?= htmlspecialchars($privacy_url, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer"
         class="btn-outline !py-2 !px-4 !text-xs w-full sm:w-auto text-center" style="border-color:rgba(0,212,255,.35);color:var(--cyan);">
        Ler política completa
      </a>
    </div>
  </div>
</div>

<!-- ══════════════════════ WHATSAPP FLOAT (DESKTOP) ══════════════════════ -->
<a href="<?= wa_link() ?>" target="_blank" rel="noopener noreferrer" aria-label="Falar pelo WhatsApp"
   class="hidden lg:flex fixed bottom-6 right-6 z-50 w-14 h-14 rounded-full items-center justify-center transition-all hover:scale-110"
   style="background:#25D366;box-shadow:0 4px 20px rgba(37,211,102,.5);" data-track="cta_float_whatsapp">
  <?= svg_icon('whatsapp', 'w-7 h-7 text-white') ?>
</a>
