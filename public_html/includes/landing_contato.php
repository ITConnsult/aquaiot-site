<?php
/**
 * Landing — formulário de contato + coluna lateral.
 * Requer: $plans; constants PHONE_DISPLAY, EMAIL_CONTACT, COMPANY_CITY; section_badge(), wa_link(), svg_icon().
 */
?>
<!-- ══════════════════════ FORMULÁRIO DE CONTATO ══════════════════════ -->
<section id="contato" class="py-28 relative" style="background:var(--navy-mid);overflow:hidden;">
  <div class="hero-orb w-80 h-80" style="background:rgba(0,212,255,.07);top:-40px;right:-60px;pointer-events:none;"></div>
  <div class="max-w-6xl mx-auto px-6">
    <div class="text-center mb-16 reveal">
      <?= section_badge('Contato') ?>
      <h2 class="syne font-extrabold mb-4" style="font-size:clamp(1.8rem,4vw,3rem);">
        Vamos conversar sobre<br>o seu <span style="color:var(--cyan);">condomínio</span>?
      </h2>
      <p class="text-lg" style="color:var(--gray);">Preencha o formulário e entraremos em contato em até 24h.</p>
    </div>

    <div class="grid lg:grid-cols-5 gap-12 items-start">
      <!-- Form (3/5) -->
      <div class="lg:col-span-3 reveal-left">
        <form id="contact-form" novalidate>
          <input type="hidden" name="contact_csrf" id="contact-csrf" value="<?= htmlspecialchars((string)($contact_csrf ?? ''), ENT_QUOTES, 'UTF-8') ?>">
          <!-- Honeypot anti-spam (invisible) -->
          <div style="position:absolute;left:-9999px;opacity:0;pointer-events:none;" aria-hidden="true">
            <input type="text" name="website" tabindex="-1" autocomplete="off">
          </div>

          <div class="grid sm:grid-cols-2 gap-5 mb-5">
            <div>
              <label class="form-label" for="name">Nome completo *</label>
              <input class="form-input" type="text" id="name" name="name" placeholder="João Silva" required autocomplete="name">
            </div>
            <div>
              <label class="form-label" for="email">E-mail *</label>
              <input class="form-input" type="email" id="email" name="email" placeholder="joao@email.com" required autocomplete="email">
            </div>
          </div>
          <div class="grid sm:grid-cols-2 gap-5 mb-5">
            <div>
              <label class="form-label" for="phone">Telefone / WhatsApp</label>
              <input class="form-input" type="tel" id="phone" name="phone" placeholder="(48) 99999-9999" autocomplete="tel">
            </div>
            <div>
              <label class="form-label" for="condo">Nome do Condomínio</label>
              <input class="form-input" type="text" id="condo" name="condo" placeholder="Cond. Exemplo">
            </div>
          </div>
          <div class="mb-5">
            <label class="form-label" for="plan">Plano de interesse</label>
            <select class="form-input" id="plan" name="plan">
              <option value="">Selecione um plano...</option>
              <?php foreach ($plans as $p): ?>
                <option value="<?= htmlspecialchars($p['badge']) ?>"><?= htmlspecialchars($p['badge']) ?> — <?= htmlspecialchars($p['name']) ?></option>
              <?php endforeach; ?>
              <option value="Não sei ainda">Ainda não sei, quero saber mais</option>
            </select>
          </div>
          <div class="mb-6">
            <label class="form-label" for="message">Mensagem *</label>
            <textarea class="form-input" id="message" name="message" rows="4"
                      placeholder="Conte um pouco sobre seu condomínio e o que você precisa..." required></textarea>
          </div>

          <div id="form-feedback" role="alert"></div>

          <button type="submit" class="btn-primary w-full mt-4" id="submit-btn">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            <span id="submit-text">Enviar Mensagem</span>
          </button>
          <p class="text-xs text-center mt-3" style="color:var(--gray);">Ou fale direto: <a href="<?= wa_link() ?>" target="_blank" style="color:var(--cyan);">WhatsApp <?= PHONE_DISPLAY ?></a></p>
        </form>
      </div>

      <!-- Contact Info (2/5) -->
      <div class="lg:col-span-2 space-y-6 reveal-right">
        <div class="rounded-2xl p-6" style="background:rgba(0,212,255,.05);border:1px solid rgba(0,212,255,.15);">
          <h3 class="syne font-bold text-lg mb-5" style="color:var(--cyan);">Fale conosco</h3>
          <div class="space-y-4">
            <a href="<?= wa_link() ?>" target="_blank" rel="noopener noreferrer"
               class="flex items-center gap-4 p-3 rounded-xl hover:bg-white/5 transition-colors group">
              <div class="w-10 h-10 rounded-full flex items-center justify-center" style="background:#25D366;">
                <?= svg_icon('whatsapp', 'w-5 h-5 text-white') ?>
              </div>
              <div>
                <p class="font-semibold text-sm">WhatsApp</p>
                <p class="text-xs" style="color:var(--gray);"><?= PHONE_DISPLAY ?></p>
              </div>
            </a>
            <a href="mailto:<?= EMAIL_CONTACT ?>"
               class="flex items-center gap-4 p-3 rounded-xl hover:bg-white/5 transition-colors group">
              <div class="w-10 h-10 rounded-full flex items-center justify-center" style="background:rgba(0,212,255,.15);color:var(--cyan);">
                <?= svg_icon('mail', 'w-5 h-5') ?>
              </div>
              <div>
                <p class="font-semibold text-sm">E-mail</p>
                <p class="text-xs" style="color:var(--gray);"><?= EMAIL_CONTACT ?></p>
              </div>
            </a>
            <div class="flex items-center gap-4 p-3">
              <div class="w-10 h-10 rounded-full flex items-center justify-center" style="background:rgba(0,212,255,.15);color:var(--cyan);">
                <?= svg_icon('location', 'w-5 h-5') ?>
              </div>
              <div>
                <p class="font-semibold text-sm">Localização</p>
                <p class="text-xs" style="color:var(--gray);"><?= COMPANY_CITY ?></p>
              </div>
            </div>
          </div>
        </div>

        <div class="rounded-2xl p-6" style="background:rgba(0,212,255,.05);border:1px solid rgba(0,212,255,.15);">
          <h3 class="syne font-bold mb-4">Proposta em 10 dias</h3>
          <p class="text-sm leading-relaxed" style="color:var(--gray);">
            Após o contato, nossa equipe elabora uma proposta personalizada para o seu condomínio válida por 10 dias,
            com visita técnica gratuita.
          </p>
          <div class="mt-4 flex items-center gap-2 text-sm" style="color:var(--cyan);">
            <div class="w-2 h-2 rounded-full blink" style="background:var(--cyan);"></div>
            Resposta em até 24h úteis
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
