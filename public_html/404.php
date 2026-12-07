<?php
/**
 * Página 404 real (HTTP 404) — evita soft-404 para index.
 */
declare(strict_types=1);

http_response_code(404);
if (!headers_sent()) {
    header('Cache-Control: no-store, no-cache, must-revalidate');
}

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/site_base_url.php';

$base_url = aquaiot_site_canonical_base_url();
$page_title = 'Página não encontrada — ' . SITE_NAME;
$tw_css_href = tailwind_stylesheet_href() . '?v=' . tailwind_stylesheet_version();
$wa_url = 'https://wa.me/' . WHATSAPP_NUMBER . '?text=' . WHATSAPP_MSG;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') ?></title>
  <meta name="robots" content="noindex, nofollow" />
  <link rel="icon" type="image/x-icon" href="/favicon.ico" />
  <link rel="stylesheet" href="<?= htmlspecialchars($tw_css_href, ENT_QUOTES, 'UTF-8') ?>" />
  <style>
    :root { --navy: #0b1a2e; --cyan: #00d4ff; --muted: #8899bb; }
    body { font-family: system-ui, sans-serif; background: var(--navy); color: #e8eef8; min-height: 100vh; margin: 0; display: flex; flex-direction: column; }
    main { flex: 1; display: flex; align-items: center; justify-content: center; padding: 2rem 1rem; }
    .box { max-width: 28rem; text-align: center; }
    h1 { font-size: 1.5rem; font-weight: 800; margin: 0 0 0.5rem; letter-spacing: -0.02em; }
    p { color: var(--muted); font-size: 0.9rem; line-height: 1.6; margin: 0 0 1.5rem; }
    .links { display: flex; flex-wrap: wrap; gap: 0.75rem; justify-content: center; }
    a.btn {
      display: inline-flex; align-items: center; justify-content: center;
      padding: 0.65rem 1.1rem; border-radius: 0.5rem; font-size: 0.85rem; font-weight: 600;
      text-decoration: none; transition: opacity 0.2s;
    }
    a.btn:hover { opacity: 0.9; }
    a.primary { background: linear-gradient(135deg, #005fa3, var(--cyan)); color: #fff; }
    a.secondary { border: 1px solid rgba(0, 212, 255, 0.35); color: var(--cyan); }
    .code { font-size: 3rem; font-weight: 800; color: rgba(0, 212, 255, 0.25); line-height: 1; margin-bottom: 0.5rem; }
  </style>
</head>
<body>
  <header class="border-b border-cyan-500/15 bg-[#0f2240]/70" style="padding:0.75rem 1rem;">
    <a href="<?= htmlspecialchars($base_url . '/', ENT_QUOTES, 'UTF-8') ?>" class="text-cyan-400 text-sm font-semibold hover:text-cyan-300" style="text-decoration:none;">← <?= htmlspecialchars(SITE_NAME, ENT_QUOTES, 'UTF-8') ?></a>
  </header>
  <main>
    <div class="box">
      <div class="code">404</div>
      <h1>Esta página não existe</h1>
      <p>O endereço pode estar incorreto ou o conteúdo foi movido. Use os links abaixo ou fale conosco pelo WhatsApp.</p>
      <div class="links">
        <a class="btn primary" href="<?= htmlspecialchars($base_url . '/', ENT_QUOTES, 'UTF-8') ?>">Página inicial</a>
        <a class="btn secondary" href="<?= htmlspecialchars($base_url . '/privacidade.php', ENT_QUOTES, 'UTF-8') ?>">Privacidade</a>
        <a class="btn secondary" href="<?= htmlspecialchars($wa_url, ENT_QUOTES, 'UTF-8') ?>" rel="noopener noreferrer" target="_blank">WhatsApp</a>
      </div>
    </div>
  </main>
</body>
</html>
