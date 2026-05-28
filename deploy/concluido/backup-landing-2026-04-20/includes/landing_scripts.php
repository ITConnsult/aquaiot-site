<?php
/**
 * Landing — carrega JavaScript da página (ficheiro estático, cache-bust por mtime).
 * URL e versão: landing_js_href() / landing_js_version() em helpers.php.
 * Número WhatsApp (wa.me após formulário): body[data-wa] no index.php.
 */
$landing_js_src = landing_js_href() . '?v=' . landing_js_version();
?>
<!-- ══════════════════════ JAVASCRIPT ══════════════════════ -->
<script src="<?= htmlspecialchars($landing_js_src, ENT_QUOTES, 'UTF-8') ?>" defer></script>
