// ── ANALYTICS: dataLayer + gtag (GA4) + Meta Pixel ──
window.aquaiotTrack = function (eventName, params) {
  params = params || {};
  window.dataLayer = window.dataLayer || [];
  dataLayer.push(Object.assign({ event: eventName }, params));
  if (typeof gtag === 'function') {
    gtag('event', eventName, params);
  }
  if (typeof fbq === 'function') {
    try {
      if (eventName === 'whatsapp_click' || eventName === 'generate_lead') {
        fbq('track', 'Lead');
      }
      if (['whatsapp_click', 'generate_lead', 'planos_vistos', 'cta_click', 'email_click'].indexOf(eventName) !== -1) {
        fbq('trackCustom', eventName, params);
      }
    } catch (e) {}
  }
};

// ── Google Consent Mode v2 + Meta Pixel (só após consentimento “Aceitar”) ──
function applyGoogleConsentV2(granted) {
  if (typeof gtag !== 'function') return;
  if (granted) {
    gtag('consent', 'update', {
      ad_storage: 'granted',
      ad_user_data: 'granted',
      ad_personalization: 'granted',
      analytics_storage: 'granted'
    });
  } else {
    gtag('consent', 'update', {
      ad_storage: 'denied',
      ad_user_data: 'denied',
      ad_personalization: 'denied',
      analytics_storage: 'denied'
    });
  }
}

function loadMetaPixel() {
  var id = document.body && document.body.getAttribute('data-meta-pixel');
  if (!id || window.__aquaiotMetaLoaded) return;
  window.__aquaiotMetaLoaded = true;
  !(function (f, b, e, v, n, t, s) {
    if (f.fbq) return;
    n = f.fbq = function () {
      n.callMethod ? n.callMethod.apply(n, arguments) : n.queue.push(arguments);
    };
    if (!f._fbq) f._fbq = n;
    n.push = n;
    n.loaded = !0;
    n.version = '2.0';
    n.queue = [];
    t = b.createElement(e);
    t.async = !0;
    t.src = v;
    s = b.getElementsByTagName(e)[0];
    s.parentNode.insertBefore(t, s);
  })(window, document, 'script', 'https://connect.facebook.net/en_US/fbevents.js');
  fbq('init', id);
  fbq('track', 'PageView');
}

try {
  if (localStorage.getItem('aquaiot_cookie_pref') === 'all') {
    loadMetaPixel();
  }
} catch (e) {}

var prefersReducedMotion = false;
try {
  prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
} catch (e) {}

function scheduleIdleWork(fn) {
  if ('requestIdleCallback' in window) {
    requestIdleCallback(fn, { timeout: 2500 });
  } else {
    setTimeout(fn, 1);
  }
}

// ── NAVBAR + barra de leitura + CTA fixa (mobile) ──
const navbar = document.getElementById('navbar');
const scrollProgress = document.getElementById('scroll-progress');
const stickyCta = document.getElementById('sticky-cta-bar');
const docScrollHeight = () => Math.max(
  document.body.scrollHeight, document.documentElement.scrollHeight,
  document.body.offsetHeight, document.documentElement.offsetHeight
);
let __scrollRaf = 0;
window.addEventListener('scroll', () => {
  if (__scrollRaf) return;
  __scrollRaf = requestAnimationFrame(() => {
    __scrollRaf = 0;
    const y = window.scrollY;
    if (navbar) navbar.classList.toggle('scrolled', y > 50);
    if (scrollProgress) {
      const h = docScrollHeight() - window.innerHeight;
      scrollProgress.style.width = (h > 0 ? Math.min(100, (y / h) * 100) : 0) + '%';
    }
    if (stickyCta) stickyCta.classList.toggle('visible', y > 360);
  });
}, { passive: true });

// ── LGPD — banner de cookies ──
(function () {
  const cookieEl = document.getElementById('cookie-consent');
  const key = 'aquaiot_cookie_pref';
  const isMobile = window.matchMedia('(max-width: 1023px)').matches;

  function clearBannerPending() {
    document.body.classList.remove('lgpd-banner-pending');
  }

  function showCookieBanner() {
    if (!cookieEl) return;
    cookieEl.classList.add('visible');
    if (isMobile) document.body.classList.add('lgpd-banner-pending');
  }

  if (cookieEl && !localStorage.getItem(key)) {
    const delay = isMobile ? 3200 : 1400;
    const runShow = () => setTimeout(showCookieBanner, delay);
    if (isMobile && document.readyState !== 'complete') {
      window.addEventListener('load', runShow, { once: true });
    } else {
      runShow();
    }
  }

  document.getElementById('cookie-accept')?.addEventListener('click', () => {
    localStorage.setItem(key, 'all');
    cookieEl?.classList.remove('visible');
    clearBannerPending();
    applyGoogleConsentV2(true);
    loadMetaPixel();
    aquaiotTrack('cookie_consent', { event_category: 'lgpd', event_label: 'accept_all' });
  });
  document.getElementById('cookie-reject')?.addEventListener('click', () => {
    localStorage.setItem(key, 'necessary');
    cookieEl?.classList.remove('visible');
    clearBannerPending();
    applyGoogleConsentV2(false);
    aquaiotTrack('cookie_consent', { event_category: 'lgpd', event_label: 'necessary_only' });
  });
})();

// ── FAQ ──
function toggleFaq(btn) {
  const answer = btn.nextElementSibling;
  const icon   = btn.querySelector('.faq-icon');
  const isOpen = !answer.classList.contains('hidden');
  document.querySelectorAll('.faq-answer').forEach(a => a.classList.add('hidden'));
  document.querySelectorAll('.faq-icon').forEach(ic => ic.style.transform = '');
  btn.setAttribute('aria-expanded', 'false');
  if (!isOpen) {
    answer.classList.remove('hidden');
    icon.style.transform = 'rotate(180deg)';
    btn.setAttribute('aria-expanded', 'true');
  }
}

// ── CONTACT FORM (AJAX) ──
const form       = document.getElementById('contact-form');
const feedback   = document.getElementById('form-feedback');
const submitBtn  = document.getElementById('submit-btn');
const submitText = document.getElementById('submit-text');
const csrfInput  = document.getElementById('contact-csrf');
const csrfBodyToken = (document.body && document.body.getAttribute('data-contact-csrf')) || '';
if (csrfInput && csrfBodyToken) {
  csrfInput.value = csrfBodyToken;
}

if (form && feedback && submitBtn && submitText) form.addEventListener('submit', async (e) => {
  e.preventDefault();
  feedback.className = '';

  const name    = form.name.value.trim();
  const email   = form.email.value.trim();
  const message = form.message.value.trim();
  if (!name || !email || !message) {
    feedback.textContent = 'Por favor, preencha os campos obrigatórios (*)';
    feedback.className   = 'error';
    return;
  }
  if (message.length < 10) {
    feedback.textContent = 'A mensagem deve ter pelo menos 10 caracteres (como no envio ao servidor).';
    feedback.className   = 'error';
    return;
  }

  aquaiotTrack('form_submit', { event_category: 'conversao', event_label: 'formulario_contato' });

  submitBtn.disabled   = true;
  submitText.textContent = 'Enviando...';

  try {
    const formData = new FormData(form);
    if (csrfBodyToken && !formData.get('contact_csrf')) {
      formData.set('contact_csrf', csrfBodyToken);
    }
    const res  = await fetch('contact/send.php', {
      method: 'POST',
      headers: csrfBodyToken ? { 'X-CSRF-Token': csrfBodyToken } : {},
      body: formData,
    });
    let data = {};
    try {
      data = await res.json();
    } catch (parseErr) {
      feedback.textContent = 'Resposta inválida do servidor. Tente novamente.';
      feedback.className   = 'error';
      return;
    }

    feedback.textContent = data.message || (data.success ? 'Enviado.' : 'Não foi possível enviar.');
    feedback.className   = data.success ? 'success' : 'error';

    if (data.success) {
      aquaiotTrack('generate_lead', { event_category: 'conversao', event_label: 'formulario_sucesso' });
      const waName  = form.name.value.trim();
      const waEmail = form.email.value.trim();
      const waPhone = form.phone.value.trim();
      const waCondo = form.condo.value.trim();
      const waPlan  = form.plan.value.trim();
      const waMsg   = form.message.value.trim();

      const lines = [
        'Olá! Acabei de preencher o formulário no site AquaIOT. Seguem meus dados:',
        '',
        `Nome: ${waName}`,
        `E-mail: ${waEmail}`,
      ];
      if (waPhone) lines.push(`Telefone: ${waPhone}`);
      if (waCondo) lines.push(`Condomínio: ${waCondo}`);
      if (waPlan)  lines.push(`Plano de interesse: ${waPlan}`);
      lines.push('', `Mensagem: ${waMsg}`);

      const waNum = (document.body && document.body.getAttribute('data-wa')) || '';
      const waUrl = 'https://wa.me/' + waNum + '?text=' + encodeURIComponent(lines.join('\n'));

      form.reset();
      setTimeout(() => window.open(waUrl, '_blank'), 2000);
    }
  } catch (err) {
    feedback.textContent = 'Erro de conexão. Tente pelo WhatsApp.';
    feedback.className   = 'error';
  } finally {
    submitBtn.disabled   = false;
    submitText.textContent = 'Enviar Mensagem';
  }
});

// ── PHONE MASK ──
const phoneInput = document.getElementById('phone');
if (phoneInput) {
  phoneInput.addEventListener('input', (e) => {
    let v = e.target.value.replace(/\D/g, '').slice(0, 11);
    if (v.length > 10) v = v.replace(/^(\d{2})(\d{5})(\d{4})$/, '($1) $2-$3');
    else if (v.length > 6) v = v.replace(/^(\d{2})(\d{4})(\d*)$/, '($1) $2-$3');
    else if (v.length > 2) v = v.replace(/^(\d{2})(\d*)$/, '($1) $2');
    e.target.value = v;
  });
}

window.toggleFaq = toggleFaq;

// ── Trabalho não crítico (reveal, contadores, tracking) — após load + idle (TBT) ──
function initLandingEnhancements() {
  if (prefersReducedMotion) {
    document.querySelectorAll('.reveal, .reveal-left, .reveal-right').forEach(el => {
      el.classList.add('visible');
    });
  } else {
    const revealObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const delay = parseInt(entry.target.dataset.delay || 0, 10);
          setTimeout(() => entry.target.classList.add('visible'), delay);
          revealObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });
    document.querySelectorAll('.reveal, .reveal-left, .reveal-right').forEach(el => revealObserver.observe(el));

    function animateCount(el, target, prefix, suffix, duration) {
      let start = 0;
      const step = target / (duration / 16);
      const run  = () => {
        start = Math.min(start + step, target);
        el.textContent = prefix + Math.floor(start) + suffix;
        if (start < target) requestAnimationFrame(run);
      };
      requestAnimationFrame(run);
    }

    const counterObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (!entry.isIntersecting) return;
        counterObserver.unobserve(entry.target);
        const raw = entry.target.dataset.count;
        if (!raw) return;
        const prefix = entry.target.dataset.prefix || '';
        const suffix = entry.target.dataset.suffix || '';
        animateCount(entry.target, parseInt(raw, 10), prefix, suffix, 1800);
      });
    }, { threshold: 0.5 });

    document.querySelectorAll('[data-count]').forEach(el => {
      if (el.classList.contains('hero-stat-val')) return;
      counterObserver.observe(el);
    });
  }

  if (!prefersReducedMotion) {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      });
    });
  }

  document.querySelectorAll('.roi-card').forEach(card => {
    card.addEventListener('mouseenter', () => card.classList.add('roi-hover'));
    card.addEventListener('mouseleave', () => card.classList.remove('roi-hover'));
  });

  document.querySelectorAll('[data-track]').forEach(el => {
    el.addEventListener('click', () => {
      const href = el.getAttribute('href') || '';
      if (href.indexOf('wa.me') !== -1) return;
      const id = el.getAttribute('data-track') || '';
      aquaiotTrack('cta_click', { event_category: 'conversao', event_label: id });
    });
  });

  document.querySelectorAll('a[href*="wa.me"]').forEach(el => {
    el.addEventListener('click', () => {
      const sec = el.closest('section');
      const loc = (sec && sec.id) ? sec.id : (el.closest('nav') ? 'navbar' : 'pagina');
      const linkId = el.getAttribute('data-track') || '';
      aquaiotTrack('whatsapp_click', { event_category: 'conversao', event_label: loc, link_id: linkId });
    });
  });

  document.querySelectorAll('a[href^="mailto"]').forEach(el => {
    el.addEventListener('click', () => aquaiotTrack('email_click', { event_category: 'conversao' }));
  });

  document.querySelectorAll('a[href*="login.php"]').forEach(el => {
    el.addEventListener('click', () => aquaiotTrack('portal_access', { event_category: 'cliente_existente' }));
  });

  const planosSection = document.getElementById('planos');
  if (planosSection) {
    const planosObserver = new IntersectionObserver(entries => {
      if (entries[0].isIntersecting) {
        aquaiotTrack('planos_vistos', { event_category: 'engajamento' });
        planosObserver.disconnect();
      }
    }, { threshold: 0.3 });
    planosObserver.observe(planosSection);
  }
}

function startLandingEnhancements() {
  scheduleIdleWork(initLandingEnhancements);
}

if (document.readyState === 'complete') {
  startLandingEnhancements();
} else {
  window.addEventListener('load', startLandingEnhancements, { once: true });
}
