<?php
/**
 * Política de Privacidade — AquaIOT (site institucional)
 * LGPD — Lei nº 13.709/2018
 */
// Política do aplicativo Android (Google Play): privacidade.php?doc=app
if (($_GET['doc'] ?? '') === 'app') {
    require __DIR__ . '/privacidade-app.php';
    exit;
}

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/site_base_url.php';
require_once __DIR__ . '/includes/helpers.php';

aquaiot_send_staging_seo_headers();

$page_title = 'Política de Privacidade — ' . SITE_NAME;
$atualizado = '10 de abril de 2026';

$base_url = aquaiot_site_canonical_base_url();
$seo_robots = aquaiot_seo_robots_content();
$canonical_priv = $base_url . '/privacidade.php';

$tw_css_href = tailwind_stylesheet_href() . '?v=' . tailwind_stylesheet_version();
$gf_montserrat_priv = 'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($page_title) ?></title>
  <meta name="robots" content="<?= htmlspecialchars($seo_robots, ENT_QUOTES, 'UTF-8') ?>" />
  <meta name="description" content="Política de privacidade e proteção de dados pessoais da AquaIOT, em conformidade com a LGPD." />
  <link rel="canonical" href="<?= htmlspecialchars($canonical_priv, ENT_QUOTES, 'UTF-8') ?>" />
  <link rel="icon" type="image/x-icon" href="/favicon.ico" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="<?= htmlspecialchars($gf_montserrat_priv, ENT_QUOTES, 'UTF-8') ?>" rel="stylesheet" media="print" onload="this.media='all'" />
  <noscript><link href="<?= htmlspecialchars($gf_montserrat_priv, ENT_QUOTES, 'UTF-8') ?>" rel="stylesheet" /></noscript>
  <link rel="stylesheet" href="<?= htmlspecialchars($tw_css_href, ENT_QUOTES, 'UTF-8') ?>" />
  <style>
    :root { --navy: #0b1a2e; --cyan: #00d4ff; --muted: #8899bb; }
    body { font-family: Montserrat, sans-serif; background: var(--navy); color: #e8eef8; line-height: 1.65; }
    .legal h2 { color: var(--cyan); font-weight: 700; font-size: 1.1rem; margin: 2rem 0 0.75rem; }
    .legal h3 { color: #c8d4e8; font-weight: 600; font-size: 0.95rem; margin: 1.25rem 0 0.5rem; }
    .legal p, .legal li { color: var(--muted); font-size: 0.9rem; }
    .legal ul { list-style: disc; padding-left: 1.25rem; margin: 0.5rem 0 1rem; }
    .legal a { color: var(--cyan); text-decoration: underline; }
  </style>
</head>
<body class="min-h-screen">
  <header class="border-b border-cyan-500/20 bg-[#0f2240]/80 backdrop-blur">
    <div class="max-w-3xl mx-auto px-4 py-4 flex items-center justify-between gap-4">
      <a href="/" class="text-cyan-400 font-semibold text-sm hover:text-cyan-300">← Voltar ao site</a>
      <span class="text-xs text-slate-500">Última atualização: <?= htmlspecialchars($atualizado) ?></span>
    </div>
  </header>

  <main class="legal max-w-3xl mx-auto px-4 py-10 pb-20">
    <h1 class="text-2xl md:text-3xl font-bold text-white mb-2">Política de Privacidade</h1>
    <p class="text-sm text-slate-500 mb-8"><?= htmlspecialchars(SITE_NAME) ?> · <?= htmlspecialchars(COMPANY_CITY) ?></p>

    <p>
      Esta Política descreve como o <strong class="text-slate-300"><?= htmlspecialchars(SITE_NAME) ?></strong> trata dados pessoais
      no âmbito do <strong class="text-slate-300">site institucional</strong> (páginas de divulgação, contato e blog vinculado),
      em conformidade com a <strong class="text-slate-300">Lei Geral de Proteção de Dados (LGPD)</strong>, Lei nº 13.709/2018.
    </p>

    <h2>1. Controlador</h2>
    <p>
      O controlador dos dados pessoais tratados por meio deste site é a <strong class="text-slate-300"><?= htmlspecialchars(COMPANY_LEGAL_NAME) ?></strong>
      (<?= htmlspecialchars(SITE_NAME) ?>), CNPJ <?= htmlspecialchars(COMPANY_CNPJ) ?>, com sede na <?= htmlspecialchars(COMPANY_LEGAL_ADDRESS) ?>,
      podendo ser contatado pelo e-mail <a href="mailto:<?= htmlspecialchars(EMAIL_CONTACT) ?>"><?= htmlspecialchars(EMAIL_CONTACT) ?></a>
      ou pelo telefone/WhatsApp indicados na página de contato.
    </p>

    <h2>2. Quais dados coletamos neste site</h2>
    <p>Podemos tratar, conforme sua interação:</p>
    <ul>
      <li><strong class="text-slate-300">Dados de contato</strong> — nome, e-mail, telefone, condomínio e mensagem enviados voluntariamente pelo formulário ou pelo WhatsApp;</li>
      <li><strong class="text-slate-300">Dados técnicos de navegação</strong> — endereço IP, tipo de navegador, páginas visitadas, data/hora de acesso, origem da visita (quando disponível);</li>
      <li><strong class="text-slate-300">Cookies e identificadores</strong> — utilizados para funcionamento do site, preferências (ex.: consentimento de cookies), medição de audiência e, quando aceito, publicidade/métricas de campanha.</li>
    </ul>

    <h2>3. Finalidades e bases legais</h2>
    <ul>
      <li><strong class="text-slate-300">Atendimento e comercialização</strong> — responder solicitações, orçamentos e suporte; bases: execução de procedimentos preliminares ou contrato e legítimo interesse, conforme o caso;</li>
      <li><strong class="text-slate-300">Melhoria do site e segurança</strong> — estatísticas agregadas, prevenção a fraudes e abusos; bases: legítimo interesse e cumprimento de obrigação legal, quando aplicável;</li>
      <li><strong class="text-slate-300">Marketing e analytics</strong> — somente quando você aceitar cookies não essenciais; base: consentimento (art. 7º, I, LGPD).</li>
    </ul>

    <h2>4. Compartilhamento</h2>
    <p>
      Podemos utilizar fornecedores de hospedagem, e-mail, analytics e tags de terceiros (por exemplo, Google Tag Manager / Google Analytics e, se configurado, Meta Pixel).
      Esses fornecedores podem tratar dados conforme suas próprias políticas, atuando em nosso nome ou como operadores, conforme a hipótese contratual.
      Não vendemos seus dados pessoais.
    </p>

    <h2>5. Cookies e preferências</h2>
    <p>
      Utilizamos banner de consentimento para que você possa aceitar cookies de medição/marketing ou restringir-se aos necessários ao funcionamento.
      Você pode alterar as preferências do navegador ou apagar cookies a qualquer momento.
    </p>

    <h2>6. Prazo de conservação</h2>
    <p>
      Mantemos os dados pelo tempo necessário para cumprir as finalidades descritas, respeitar prazos legais ou resolver questões judiciais/administrativas.
      Mensagens de contato podem ser arquivadas pelo período razoável para acompanhamento comercial e histórico de atendimento.
    </p>

    <h2>7. Seus direitos (LGPD)</h2>
    <p>Você pode solicitar, a qualquer momento:</p>
    <ul>
      <li>confirmação da existência de tratamento;</li>
      <li>acesso, correção ou atualização;</li>
      <li>anonimização, bloqueio ou eliminação de dados desnecessários ou tratados em desconformidade;</li>
      <li>portabilidade, nas hipóteses legais;</li>
      <li>informação sobre compartilhamentos;</li>
      <li>revogação do consentimento, quando o tratamento se basear nele.</li>
    </ul>
    <p>
      Pedidos podem ser enviados para <a href="mailto:<?= htmlspecialchars(EMAIL_CONTACT) ?>"><?= htmlspecialchars(EMAIL_CONTACT) ?></a>.
      Você também pode contatar a Autoridade Nacional de Proteção de Dados (ANPD), conforme regulamentação vigente.
    </p>

    <h2>8. Segurança</h2>
    <p>
      Adotamos medidas técnicas e administrativas compatíveis com o risco do tratamento, visando proteger os dados contra acessos não autorizados e situações acidentais ou ilícitas.
    </p>

    <h2>9. Alterações</h2>
    <p>
      Podemos atualizar esta Política para refletir mudanças no site, na legislação ou nas práticas de privacidade.
      A data da última versão será indicada no topo desta página.
    </p>

    <h2>10. Plataforma AquaIOT (clientes)</h2>
    <p>
      O acesso ao <strong class="text-slate-300">painel / aplicativo</strong> de telemetria dos condomínios pode estar sujeito a termos e políticas específicas,
      além desta página. Em caso de dúvida, utilize o canal de suporte ou comercial informado no contrato ou no site.
    </p>
  </main>

  <footer class="fixed bottom-0 left-0 right-0 py-3 text-center text-xs border-t border-cyan-500/15 bg-[#0a1628]/95">
    <a href="/" class="text-cyan-400 hover:underline">Voltar à página inicial</a>
    · <a href="mailto:<?= htmlspecialchars(EMAIL_CONTACT) ?>" class="text-cyan-400 hover:underline">Contato</a>
  </footer>
</body>
</html>
