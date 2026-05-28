<?php
/**
 * Landing — carrega JavaScript da página (ficheiro estático, cache-bust por mtime).
 * URL e versão: landing_js_href() / landing_js_version() em helpers.php.
 * Número WhatsApp (wa.me após formulário): body[data-wa] no index.php.
 */
$landing_js_src = landing_js_href() . '?v=' . landing_js_version();
$gtm_id_scripts = defined('GTM_CONTAINER_ID') ? trim((string) GTM_CONTAINER_ID) : '';
?>
<?php if ($gtm_id_scripts !== ''): ?>
<!-- Google Tag Manager (adiado — reduz TBT; Consent Mode já está no <head>) -->
<script>
(function () {
  var id = <?= json_encode($gtm_id_scripts, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
  function loadGtm() {
    if (window.__aquaiotGtmLoaded) return;
    window.__aquaiotGtmLoaded = true;
    (function (w, d, s, l, i) {
      w[l] = w[l] || [];
      w[l].push({ 'gtm.start': new Date().getTime(), event: 'gtm.js' });
      var f = d.getElementsByTagName(s)[0];
      var j = d.createElement(s);
      var dl = l !== 'dataLayer' ? '&l=' + l : '';
      j.async = true;
      j.src = 'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
      f.parentNode.insertBefore(j, f);
    })(window, document, 'script', 'dataLayer', id);
  }
  function scheduleGtm() {
    if ('requestIdleCallback' in window) {
      requestIdleCallback(loadGtm, { timeout: 3500 });
    } else {
      setTimeout(loadGtm, 2000);
    }
  }
  if (document.readyState === 'complete') {
    scheduleGtm();
  } else {
    window.addEventListener('load', scheduleGtm, { once: true });
  }
})();
</script>
<?php endif; ?>
<!-- ══════════════════════ JAVASCRIPT ══════════════════════ -->
<script src="<?= htmlspecialchars($landing_js_src, ENT_QUOTES, 'UTF-8') ?>" defer></script>
