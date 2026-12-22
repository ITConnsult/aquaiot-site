<?php
/**
 * Política de Privacidade — Aplicativo AquaIoT (Android)
 * LGPD — Lei nº 13.709/2018
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/site_base_url.php';
require_once __DIR__ . '/includes/helpers.php';

aquaiot_send_staging_seo_headers();

$page_title = 'Política de Privacidade do Aplicativo — ' . SITE_NAME;
$atualizado = '17 de novembro de 2026';

$base_url = aquaiot_site_canonical_base_url();
$seo_robots = aquaiot_seo_robots_content();
$canonical_priv = $base_url . '/privacidade.php?doc=app';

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
  <meta name="description" content="Política de privacidade do aplicativo AquaIoT para síndicos e administradoras, em conformidade com a LGPD." />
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
    <h1 class="text-2xl md:text-3xl font-bold text-white mb-2">Política de Privacidade do Aplicativo AquaIoT</h1>
    <p class="text-sm text-slate-500 mb-8"><?= htmlspecialchars(SITE_NAME) ?> · <?= htmlspecialchars(COMPANY_CITY) ?></p>

    <p>
      Esta Política explica como o aplicativo <strong class="text-slate-300">AquaIoT</strong> (Android, pacote <code>br.com.aquaiot.app</code>) trata dados pessoais,
      em conformidade com a <strong class="text-slate-300">Lei Geral de Proteção de Dados (LGPD)</strong>, Lei nº 13.709/2018. O aplicativo é destinado a
      síndicos, administradoras e equipes que acompanham reservatórios, bombas, medidores individuais de água e o rateio da conta de água
      de condomínios atendidos pela AquaIoT e pela plataforma Hidro-v3. Para o site institucional, veja a
      <a href="/privacidade.php">Política de Privacidade do site</a>.
    </p>

    <h2>1. Controlador</h2>
    <p>
      O controlador dos dados é a <strong class="text-slate-300"><?= htmlspecialchars(COMPANY_LEGAL_NAME) ?></strong>
      (<?= htmlspecialchars(SITE_NAME) ?>), CNPJ <?= htmlspecialchars(COMPANY_CNPJ) ?>, com sede na <?= htmlspecialchars(COMPANY_LEGAL_ADDRESS) ?>. Contato:
      <a href="mailto:<?= htmlspecialchars(EMAIL_CONTACT) ?>"><?= htmlspecialchars(EMAIL_CONTACT) ?></a>.
      Quando o aplicativo é usado por um condomínio ou administradora contratante, essa organização decide quem tem acesso
      e quais dados do condomínio são cadastrados.
    </p>

    <h2>2. Dados tratados pelo aplicativo</h2>
    <ul>
      <li><strong class="text-slate-300">Conta de acesso</strong> — nome, e-mail, perfil (síndico, administradora etc.), empresa e condomínios liberados. A conta é criada pela administração do condomínio ou pela AquaIoT; não há cadastro aberto no aplicativo. A senha nunca fica guardada no aparelho.</li>
      <li><strong class="text-slate-300">Sessão</strong> — um código de acesso (token) guardado de forma criptografada no armazenamento seguro do Android, para manter você conectado.</li>
      <li><strong class="text-slate-300">Biometria</strong> — se você ativar o desbloqueio por digital ou rosto, a verificação é feita <strong class="text-slate-300">pelo próprio Android</strong>. O aplicativo e a AquaIoT não recebem nem guardam sua impressão digital ou imagem do rosto.</li>
      <li><strong class="text-slate-300">Notificações</strong> — identificador de notificações do aparelho, modelo do aparelho e idioma, para enviar alertas de reservatórios, bombas, vazamentos e medidores.</li>
      <li><strong class="text-slate-300">Câmera, fotos e arquivos</strong> — usados <strong class="text-slate-300">somente quando você escolhe</strong> fotografar ou anexar a conta da companhia de água para criar um extrato de rateio. A imagem ou PDF é enviado aos nossos servidores e fica anexado ao extrato do condomínio.</li>
      <li><strong class="text-slate-300">Dados do condomínio</strong> — níveis dos reservatórios, estado das bombas, leituras e consumo dos medidores por apartamento, alertas e extratos de rateio (valores por unidade).</li>
      <li><strong class="text-slate-300">Registros de segurança</strong> — data, hora, endereço IP e ações realizadas (entrada, criação de extrato, tratamento de alertas), para auditoria e prevenção de fraudes.</li>
    </ul>
    <p>O aplicativo <strong class="text-slate-300">não exibe anúncios</strong>, <strong class="text-slate-300">não usa ferramentas de rastreamento publicitário</strong> e <strong class="text-slate-300">não acessa sua localização, contatos ou microfone</strong>.</p>

    <h2>3. Finalidades e bases legais</h2>
    <ul>
      <li>Permitir o acesso e mostrar as informações do condomínio — execução de contrato (art. 7º, V);</li>
      <li>Enviar alertas por notificação — execução de contrato e legítimo interesse na segurança hídrica do condomínio (art. 7º, V e IX); você pode desativar as notificações nas configurações do Android;</li>
      <li>Ler automaticamente a conta da companhia de água para preencher o extrato — execução de contrato; os campos lidos são sempre conferidos por uma pessoa antes do rateio;</li>
      <li>Segurança, auditoria e cumprimento de obrigações legais — legítimo interesse e obrigação legal (art. 7º, II e IX).</li>
    </ul>

    <h2>4. Compartilhamento e operadores</h2>
    <ul>
      <li><strong class="text-slate-300">Hospedagem</strong> dos servidores da AquaIoT e da plataforma Hidro-v3;</li>
      <li><strong class="text-slate-300">Expo (650 Industries) e Google Firebase Cloud Messaging</strong> — entrega das notificações ao aparelho;</li>
      <li><strong class="text-slate-300">Anthropic</strong> — serviço de inteligência artificial que lê a foto ou o PDF da conta de água e devolve os campos (datas de leitura, consumo, valor, vencimento). O conteúdo é usado apenas para essa leitura, conforme os termos comerciais do fornecedor, que não o utilizam para treinar seus modelos.</li>
    </ul>
    <p>
      Alguns desses fornecedores podem tratar dados fora do Brasil; nesses casos a transferência ocorre com as garantias do art. 33 da LGPD
      (cláusulas contratuais e fornecedores com padrões adequados de proteção). <strong class="text-slate-300">Não vendemos dados pessoais.</strong>
    </p>

    <h2>5. Segurança</h2>
    <p>
      Toda a comunicação usa conexão criptografada (HTTPS). Os arquivos enviados passam por verificação de tipo e conteúdo antes de serem aceitos.
      O acesso de cada pessoa é limitado aos condomínios liberados para ela, e os perfis de gestão podem exigir verificação em duas etapas.
    </p>

    <h2>6. Prazo de conservação</h2>
    <p>
      Os dados da conta ficam ativos enquanto houver contrato e acesso liberado. Extratos e contas de água seguem os prazos de guarda exigidos
      para prestação de contas do condomínio. Identificadores de notificação são apagados ao sair da conta no aplicativo ou quando o aparelho deixa de recebê-las.
      Registros de acesso são mantidos pelo prazo do Marco Civil da Internet (mínimo de 6 meses).
    </p>

    <h2 id="exclusao">7. Seus direitos e exclusão da conta</h2>
    <p>Você pode solicitar confirmação, acesso, correção, anonimização, portabilidade, informação sobre compartilhamentos e eliminação dos seus dados (art. 18 da LGPD).</p>
    <p>
      <strong class="text-slate-300">Para excluir sua conta e os dados pessoais associados</strong>, envie um e-mail para
      <a href="mailto:<?= htmlspecialchars(EMAIL_CONTACT) ?>?subject=Excluir%20conta%20do%20aplicativo%20AquaIoT"><?= htmlspecialchars(EMAIL_CONTACT) ?></a>
      com o assunto "Excluir conta do aplicativo AquaIoT", a partir do e-mail cadastrado. Confirmamos e concluímos em até 15 dias.
      Dados do condomínio que precisam ser guardados por obrigação legal (como extratos de rateio) são mantidos sem vínculo com a sua conta.
      Ao tocar em "Sair da conta" no aplicativo, a sessão e o identificador de notificações do aparelho são apagados imediatamente.
    </p>
    <p>Você também pode contatar a Autoridade Nacional de Proteção de Dados (ANPD).</p>

    <h2>8. Crianças e adolescentes</h2>
    <p>O aplicativo é destinado a adultos responsáveis pela gestão de condomínios e não se destina a menores de 18 anos.</p>

    <h2>9. Alterações</h2>
    <p>Podemos atualizar esta Política. A data da última versão fica no topo desta página e mudanças relevantes são avisadas no aplicativo.</p>
  </main>

  <footer class="fixed bottom-0 left-0 right-0 py-3 text-center text-xs border-t border-cyan-500/15 bg-[#0a1628]/95">
    <a href="/" class="text-cyan-400 hover:underline">Voltar à página inicial</a>
    · <a href="mailto:<?= htmlspecialchars(EMAIL_CONTACT) ?>" class="text-cyan-400 hover:underline">Contato</a>
  </footer>
</body>
</html>
