<?php
/**
 * AquaIOT — Configurações Globais do Site
 * Edite este arquivo para personalizar o conteúdo sem tocar no HTML.
 */

// ── INFORMAÇÕES DA EMPRESA ──────────────────────────────────────────────────
define('SITE_NAME',        'AquaIOT');
define('SITE_TAGLINE',     'Monitoramento de água para condomínios no Brasil');
define('SITE_DESCRIPTION', "Nível da caixa d'água e bombas no celular, com alertas, individualização por apartamento e análise da conta de água com IA para condomínios.");
define('SITE_URL',         'https://aquaiot.com.br');

// ── URL PÚBLICA (SEO / Open Graph) ─────────────────────────────────────────
/** Vazio = canonical/OG usam o host atual (homolog em hmlg…). Preencha ex.: https://aquaiot.com.br para forçar produção em qualquer ambiente. */
define('SITE_URL_PUBLIC',  '');

// ── ANALYTICS (preencha IDs; vazio '' desativa o trecho correspondente) ─────
/** No GTM: Admin → Privacidade do container → ativar “Modo de consentimento” e vincular tipos às tags (GA4, Ads, etc.). */
define('GTM_CONTAINER_ID',   'GTM-MJ3LF5N5');
/** GA4 direto no site. Com GTM ativo, o index ignora este ID (evita gtag.js duplicado / TBT). Use '' se o GA4 estiver só no GTM. */
define('GA4_MEASUREMENT_ID', 'G-3LYEMSBN0Z');
/** Meta (Facebook) Pixel — só o ID numérico, ex.: 1234567890123456 */
define('META_PIXEL_ID',      '');

// ── LGPD / PRIVACIDADE ──────────────────────────────────────────────────────
/** URL completa da política (banner de cookies / rodapé). Vazio = {host}/privacidade.php */
define('PRIVACY_POLICY_URL', '');

// ── CONTATO ─────────────────────────────────────────────────────────────────
define('WHATSAPP_NUMBER',  '5548998624844');
define('WHATSAPP_MSG',     urlencode('Olá! Gostaria de saber mais sobre o sistema AquaIOT para meu condomínio.'));
define('EMAIL_CONTACT',    'comercial@aquaiot.com.br');
define('PHONE_DISPLAY',    '(48) 99862-4844');

// Orçamento rápido (/orcamento/): mensalidade aproximada por medidor de água (R$/mês).
// Instalação só após visita técnica; o valor final é confirmado no contato.
// Cópia do e-mail de cada pedido do orçamento rápido (/orcamento/), além do EMAIL_CONTACT.
define('ORCAMENTO_EMAIL_COPIA', ['l.oliveira@itconnsult.com.br']);
define('ORCAMENTO_VALOR_MEDIDOR', 6.00);
// Só mostra a mensalidade por medidor acima deste número de medidores; até ele é sob consulta.
define('ORCAMENTO_MEDIDORES_MINIMO', 12);

// Presenças oficiais (sameAs dos dados estruturados, rodapé e páginas). Vazio = não aparece.
define('PLAY_STORE_URL',   'https://play.google.com/store/apps/details?id=br.com.aquaiot.app');
define('SOCIAL_INSTAGRAM', 'https://www.instagram.com/aqua.iot/');
define('SOCIAL_LINKEDIN',  '');

/** @return list<string> URLs oficiais da empresa (schema sameAs). */
function aquaiot_same_as(): array
{
    return array_values(array_filter(['https://wa.me/' . WHATSAPP_NUMBER, PLAY_STORE_URL, SOCIAL_INSTAGRAM, SOCIAL_LINKEDIN]));
}
// Sede conforme o cartão CNPJ (o Perfil da Empresa no Google deve ter o mesmo endereço: NAP consistente).
define('COMPANY_STREET',   'R. Vitor Konder, 223, sala 1108');
define('COMPANY_DISTRICT', 'Centro');
define('COMPANY_LOCALITY', 'Florianópolis');
define('COMPANY_REGION',   'SC');
define('COMPANY_ZIP',      '88015-400');
// Dados legais (cartão CNPJ).
define('COMPANY_LEGAL_NAME',    'AQUAIOT TECNOLOGIA EM GESTAO HIDRICA LTDA');
define('COMPANY_CNPJ',          '70.771.444/0001-06');
define('COMPANY_LEGAL_ADDRESS', 'R. Vitor Konder, 223, sala 1108 · Centro, Florianópolis/SC · CEP 88015-400');
define('COMPANY_CITY',     'R. Vitor Konder, 223, sala 1108 · Centro, Florianópolis/SC');

// ── EQUIPE ──────────────────────────────────────────────────────────────────
define('TEAM', serialize([
    ['name' => 'Reginaldo Prates',  'role' => 'Responsável Comercial'],
    ['name' => 'Leandro Oliveira',  'role' => 'Responsável Técnico'],
]));

// ── ESTATÍSTICAS HERO ───────────────────────────────────────────────────────
define('STATS', serialize([
    ['value' => '+80',   'label' => "Condomínios\nmonitorados"],
    ['value' => '24/7',  'label' => "Monitoramento\ncontinuo"],
    ['value' => 'Local', 'label' => "Suporte\nespecializado"],
]));

// ── CLIENTES TICKER ─────────────────────────────────────────────────────────
define('TICKER_CLIENTS', serialize([
    'Condomínio Inês de Castro',
    'Condomínio Irmãos Vilas Boas',
    'Condomínio Residencial Beija-Flor',
    'Condomínio Residencial Chalé Ponta das Canas',
    'Condomínio Parque Sul',
    'Torres do Atlântico',
    'Residencial Ilha Verde',
]));

// ── FEATURES ────────────────────────────────────────────────────────────────
define('FEATURES', serialize([
    [
        'icon'  => 'trending-up',
        'badge' => 'NOVO',
        'title' => 'Individualização por Unidade',
        'desc'  => 'Medição de água fria/quente em cada apartamento, rateio justo da fatura e consumo em tempo real no aplicativo AquaIOT.',
    ],
    [
        'icon'  => 'chart-bar',
        'title' => 'Nível dos Reservatórios',
        'desc'  => 'Superior e inferior em tempo real, com histórico e alertas de nível crítico.',
    ],
    [
        'icon'  => 'lightning-bolt',
        'title' => 'Status das Bombas',
        'desc'  => 'Ligada, desligada, em falha ou com surtos elétricos — você saberá na hora.',
    ],
    [
        'icon'  => 'trending-up',
        'title' => 'Consumo de Água',
        'desc'  => 'Medição em m³ com gráficos e relatórios mensais para gestão eficiente.',
    ],
    [
        'icon'  => 'shield-check',
        'badge' => 'NOVO',
        'title' => 'Detecção de Vazamento',
        'desc'  => 'Monitoramento automático do consumo noturno e diário. Alerta imediato se detectar fluxo anormal — mesmo enquanto o condomínio dorme.',
    ],
    [
        'icon'  => 'clock',
        'badge' => 'NOVO',
        'title' => 'Autonomia Hídrica',
        'desc'  => 'Saiba exatamente quantas horas ou dias de água restam nos reservatórios com base no consumo histórico real. Alertas automáticos quando a autonomia cair abaixo do limite configurado.',
    ],
    [
        'icon'  => 'exclamation-circle',
        'badge' => 'NOVO',
        'title' => 'Detecção de Falta d\'Água da Rede',
        'desc'  => 'O sistema identifica quando o reservatório inferior não está sendo reabastecido pela concessionária — mesmo sem interrupção declarada. Alerta automático para agir antes que falte água.',
    ],
    [
        'icon'  => 'bell',
        'title' => 'Alertas em Tempo Real',
        'desc'  => 'Notificações push no celular para síndico e zelador: nível crítico, falha na bomba, vazamento e consumo anômalo.',
    ],
    [
        'icon'  => 'device-mobile',
        'title' => 'Controle Remoto',
        'desc'  => 'Painel de controle local e remoto para ligar/desligar bombas de qualquer lugar.',
    ],
    [
        'icon'  => 'switch-horizontal',
        'title' => 'Revezamento de Bombas',
        'desc'  => 'Alternância automática entre bombas para prolongar a vida útil dos equipamentos.',
    ],
    [
        'icon'  => 'sparkles',
        'badge' => 'NOVO',
        'title' => 'Análise IA de Faturas',
        'desc'  => 'IA extrai e compara o consumo cobrado pela concessionária com os dados reais do sensor, detecta divergências e identifica a tarifa por m³.',
    ],
    [
        'icon'  => 'chart-pie',
        'title' => 'Diagnóstico Inteligente de Consumo',
        'desc'  => 'IA analisa o histórico operacional e entrega: tendência de consumo, previsão do mês atual em m³ e R$, saúde das bombas, padrões identificados e recomendações acionáveis.',
    ],
    [
        'icon'  => 'download',
        'title' => 'App Instalável no Celular',
        'desc'  => 'Instale o AquaIOT direto na tela inicial do seu smartphone (PWA). Acesso com um toque, notificações nativas e funcionamento offline.',
    ],
    [
        'icon'  => 'document-report',
        'title' => 'Relatórios Completos',
        'desc'  => 'Exportação de dados históricos para apresentações em assembleias de condomínio.',
    ],
]));

// ── PLANOS ───────────────────────────────────────────────────────────────────
define('PLANS', serialize([
    // Ordem: Individualização · Médio · Nível (destaque) · Completo
    [
        'badge'      => 'Novo serviço',
        'name'       => 'Individualização',
        'desc'       => 'Consumo por apartamento + app em tempo real',
        'price'      => 'Sob consulta',
        'price_unit' => '/ unidade',
        'note'       => 'Projeto por torres e quantidade de apartamentos',
        'offer'      => '',
        'featured'   => false,
        'champion'   => false,
        'is_new'     => true,
        'items_ok'   => [
            'Medidor de água fria em cada unidade',
            'Gateway e leitura remota na área comum',
            'Consumo por apartamento em tempo real no app',
            'Rateio proporcional da fatura do condomínio',
            'Alertas de consumo atípico por unidade',
            'Relatórios para assembleia e administradora',
            'Plataforma AquaIOT (histórico e nuvem)',
        ],
        'items_no'   => [
            'Monitoramento de reservatórios e bombas',
            'Controle e proteção das bombas',
            'Análise IA de faturas do hidrômetro geral',
        ],
        'wa_msg'     => urlencode('Olá! Tenho interesse na individualização de consumo de água com monitoramento em tempo real para meu condomínio.'),
    ],
    [
        'badge'      => 'Intermediário',
        'name'       => 'KIT Médio',
        'desc'       => 'Nível + controle de bombas',
        'price'      => 'Sob consulta',
        'price_unit' => '',
        'note'       => 'Personalizado para o seu condomínio',
        'offer'      => '',
        'featured'   => false,
        'champion'   => false,
        'items_ok'   => [
            'Nível dos reservatórios superior e inferior',
            'Controle e proteção das bombas',
            'Revezamento automático de bombas',
            'Painel de controle local e remoto',
            'Agendamento de manutenções',
            'Relatórios e histórico completo',
            'Relatórios Assembleia de condomínio (Novo)',
            'Alertas por app',
            'Consumo aproximado de água',
        ],
        'items_no'   => [
            'Individualização de consumo por unidade',
            'Consumo em tempo real',
            'Detecção automática de vazamento',
            'Análise IA de faturas',
            'Diagnóstico Inteligente de Consumo (IA)',
        ],
        'wa_msg'     => urlencode('Olá! Tenho interesse no plano Intermediário da AquaIOT.'),
    ],
    [
        'badge'      => 'Mais Popular',
        'name'       => 'KIT Nível Basico',
        'desc'       => 'Monitoramento essencial de reservatórios',
        'price'      => 'Sob consulta',
        'price_unit' => '',
        'note'       => 'Personalizado para o seu condomínio',
        'offer'      => '',
        'featured'   => true,
        'champion'   => true,
        'items_ok'   => [
            'Nível dos reservatórios superior / inferior',
            'Consumo aproximado de água',
            'Alertas por app',
        ],
        'items_no'   => [
            'Individualização de consumo por unidade',
            'Controle e proteção das bombas',
            'Revezamento automático de bombas',
            'Consumo em tempo real',
            'Detecção automática de vazamento',
            'Análise IA de faturas',
            'Diagnóstico Inteligente de Consumo (IA)',
        ],
        'wa_msg'     => urlencode('Olá! Tenho interesse no plano Básico da AquaIOT.'),
    ],
    [
        'badge'      => 'Completo',
        'name'       => 'KIT Completo',
        'desc'       => 'Controle total do sistema hídrico',
        'price'      => 'Sob consulta',
        'price_unit' => '',
        'note'       => 'Personalizado para o seu condomínio',
        'offer'      => '',
        'featured'   => false,
        'champion'   => false,
        'items_ok'   => [
            'Nível dos reservatórios superior e inferior',
            'Controle e proteção das bombas',
            'Revezamento automático de bombas',
            'Painel de controle local e remoto',
            'Consumo em tempo real',
            'Agendamento de manutenções',
            'Relatórios e histórico completo',
            'Relatórios Assembleia de condomínio (Novo)',
            'Detecção de Vazamento (Novo)',
            'Autonomia Hídrica (Novo)',
            'Detecção de Falta d\'Água da Rede (Novo)',
            'Análise IA de faturas',
            'Diagnóstico Inteligente de Consumo (IA)',
            'Individualização de consumo por unidade (medidores por apartamento)',
        ],
        'items_no'   => [
            
        ],
        'wa_msg'     => urlencode('Olá! Tenho interesse no plano Completo da AquaIOT.'),
    ],
]));

// ── DEPOIMENTOS ──────────────────────────────────────────────────────────────
define('TESTIMONIALS', serialize([
    [
        'name'    => 'Silvio A.',
        'role'    => 'Síndico · Cond. Inês de Castro',
        'initial' => 'M',
        'stars'   => 5,
        'text'    => 'Antes eu precisava subir no telhado para verificar o nível das caixas. Agora vejo tudo pelo celular. É uma transformação completa na gestão do condomínio.',
    ],
    [
        'name'    => 'Tatiane D.',
        'role'    => 'Administradora · Cond. Beija-Flor',
        'initial' => 'A',
        'stars'   => 5,
        'text'    => 'Recebi o alerta de nível crítico às 2 da manhã e consegui acionar a solução antes que faltasse água para os moradores. Valeu cada centavo investido.',
    ],
    [
        'name'    => 'João S.',
        'role'    => 'Zelador · Condominio Chalé Ponta das Canas',
        'initial' => 'R',
        'stars'   => 5,
        'text'    => 'A instalação foi rápida e a equipe muito profissional. O sistema detectou uma falha na bomba que teríamos descoberto só quando faltasse água. Excelente investimento.',
    ],
]));

// ── FAQ ──────────────────────────────────────────────────────────────────────
define('FAQ_ITEMS', serialize([
    [
        'q' => 'O que é individualização de consumo de água na AquaIOT?',
        'a' => 'É a medição do consumo de água fria em cada unidade do condomínio, com leitura remota integrada à plataforma e ao aplicativo. Mesmo quando existe apenas um hidrômetro junto à concessionária, o condomínio passa a ratear a fatura com base no volume real de cada apartamento, com histórico, alertas e relatórios para assembleia. O projeto inclui dimensionamento, instalação dos medidores, gateway de concentração e monitoramento mensal na nuvem.',
    ],
    [
        'q' => 'A instalação causa muita obra no condomínio?',
        'a' => 'Não. A instalação é minimamente invasiva. Os sensores hidrostáticos são instalados nos reservatórios existentes e a adequação elétrica é feita com os cabos já disponíveis. Em média, a instalação leva algumas horas sem necessidade de obras.',
    ],
    [
        'q' => 'O sistema funciona sem internet no local?',
        'a' => 'O sistema utiliza conexão à internet para enviar dados e alertas em tempo real. Contudo, os controles locais das bombas continuam funcionando mesmo sem conexão. Recomendamos uma conexão WiFi estável no local da instalação.',
    ],
    [
        'q' => 'Quantas pessoas podem acompanhar o sistema?',
        'a' => 'Múltiplos usuários podem ser cadastrados na plataforma com diferentes níveis de acesso. Síndico, zelador e administradora podem monitorar simultaneamente sem custos adicionais por usuário.',
    ],
    [
        'q' => 'Serve para condomínios de qualquer tamanho?',
        'a' => 'Sim! Atendemos desde pequenos edifícios residenciais até grandes complexos empresariais e condomínios horizontais. O sistema é escalável — cada reservatório pode ter seu próprio kit conectado à mesma plataforma de gestão.',
    ],
    [
        'q' => 'Como é o suporte técnico pós-instalação?',
        'a' => 'Oferecemos suporte técnico via WhatsApp e plataforma web. A mensalidade inclui manutenção da plataforma, atualizações e suporte remoto. Para problemas de hardware, nossa equipe atende presencialmente em Santa Catarina e em outros estados.',
    ],
    [
        'q' => 'Existe garantia nos equipamentos instalados?',
        'a' => 'Sim, todos os equipamentos possuem garantia do fabricante e suporte técnico da AquaIOT. Em caso de falha no hardware dentro do período de garantia, realizamos a substituição sem custo adicional.',
    ],
    [
        'q' => 'O sistema detecta vazamentos automaticamente?',
        'a' => 'Sim. O AquaIOT monitora o consumo do hidrômetro em tempo real e aplica duas regras automáticas: (1) consumo noturno — se detectar fluxo acima do limite configurado entre 00h e 05h (quando o uso normal é mínimo), dispara alerta imediato; (2) consumo diário anômalo — se o consumo do dia ultrapassar o múltiplo da média histórica dos últimos 3 meses, você é notificado. Os thresholds são configuráveis por condomínio.',
    ],
    [
        'q' => 'O que é o Diagnóstico Inteligente de Consumo?',
        'a' => 'É uma análise gerada por IA (modelo Claude da Anthropic) com base no histórico operacional do condomínio. O diagnóstico entrega: tendência de consumo (crescente, estável ou decrescente), previsão de consumo e custo para o mês atual em m³ e R$, saúde das bombas, padrões identificados no comportamento hídrico e recomendações acionáveis para reduzir custos e evitar problemas. Disponível no plano Completo.',
    ],
    [
        'q' => 'O sistema possui análise por Inteligência Artificial?',
        'a' => 'Sim! O plano Completo inclui análise de faturas com IA. Basta enviar a fatura da concessionária (CASAN, SABESP, COPASA, CAGECE, SAAE e outras) e a IA extrai automaticamente a tarifa por m³, compara o consumo cobrado com os dados reais do sensor, detecta divergências e sugere ações para reduzir custos. A análise é gerada pelo modelo Claude da Anthropic.',
    ],
    [
        'q' => 'Os dados do condomínio ficam seguros na plataforma?',
        'a' => 'Sim. Todos os dados são transmitidos com criptografia e armazenados com controle de acesso por usuário. Cada condômino, síndico e zelador tem credenciais individuais e acesso apenas aos sistemas autorizados. O histórico completo é mantido na nuvem com backup automático.',
    ],
    [
        'q' => 'Qual é a origem e certificação dos equipamentos utilizados?',
        'a' => 'Todos os equipamentos embarcados na solução AquaIOT são desenvolvidos com tecnologia Tron — empresa brasileira com mais de 35 anos de experiência em automação e controle, fundada em 1986. Todos os dispositivos possuem certificação ANATEL (Agência Nacional de Telecomunicações), garantindo conformidade com as normas técnicas brasileiras de homologação de hardware.',
    ],
    [
        'q' => 'O sistema funciona com qualquer tipo de reservatório?',
        'a' => 'Sim. Os sensores hidrostáticos da AquaIOT são compatíveis com reservatórios de fibra de vidro, polietileno (caixa d\'água comum), concreto, inox e aço carbono. O sensor é submergível e calibrado para trabalhar com diferentes alturas e capacidades — de pequenas caixas de 500 litros até grandes cisternas de centenas de metros cúbicos.',
    ],
    [
        'q' => 'O que é a Autonomia Hídrica e como é calculada?',
        'a' => 'A Autonomia Hídrica é um indicador exclusivo da plataforma AquaIOT que mostra por quantas horas ou dias o condomínio consegue se manter abastecido com a água atual nos reservatórios, sem reabastecimento da concessionária. O cálculo usa o volume atual (nível % × capacidade configurada) dividido pelo consumo médio diário dos últimos 3 meses — obtido diretamente do hidrômetro. O síndico pode configurar alertas de atenção e crítico em horas, personalizados para cada condomínio.',
    ],
]));

// ── BENEFÍCIOS ────────────────────────────────────────────────────────────────
define('BENEFITS', serialize([
    ['emoji' => '🏠', 'title' => 'Consumo justo por apartamento', 'desc' => 'Individualização com medidores por unidade e leitura em tempo real no app — rateio transparente e menos conflito em assembleia.'],
    ['emoji' => '📱', 'title' => 'Controle na palma da mão',       'desc' => 'Instale o app AquaIOT direto no celular (PWA). Acesse o status completo do seu sistema de água de qualquer lugar, com ou sem internet.'],
    ['emoji' => '💧', 'title' => 'Detecção de vazamento 24/7',     'desc' => 'O sistema monitora o consumo noturno e diário automaticamente. Se detectar fluxo anormal — mesmo às 3h da manhã — você recebe um alerta imediato.'],
    ['emoji' => '💰', 'title' => 'Economia comprovada',             'desc' => 'Menos chamadas emergenciais, zero desperdício por transbordamento, fatura correta e manutenção planejada. ROI já no primeiro mês.'],
    ['emoji' => '🛡️', 'title' => 'Proteção das bombas',            'desc' => 'Detecção de surtos elétricos e falhas antes que causem danos sérios. Prolonga a vida útil dos equipamentos em anos.'],
    ['emoji' => '📊', 'title' => 'Decisões baseadas em dados',     'desc' => 'Dashboards em tempo real, histórico completo e análise IA. Apresente dados concretos em assembleias — sem achismos.'],
    ['emoji' => '🤖', 'title' => 'Análise com Inteligência Artificial', 'desc' => 'IA extrai a tarifa por m³ da fatura, compara com os dados reais do sensor, detecta cobranças incorretas e sugere ações concretas de economia.'],
]));

// ── .env opcional (raiz do domínio e public_html/private) — SMTP do formulário de contato ──
foreach ([dirname(__DIR__) . '/private/.env', __DIR__ . '/private/.env'] as $__envFile) {
    if (!@is_readable($__envFile)) {
        continue;
    }
    foreach (file($__envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $__ln) {
        $__ln = trim($__ln);
        if ($__ln === '' || $__ln[0] === '#' || !str_contains($__ln, '=')) {
            continue;
        }
        [$__k, $__v] = explode('=', $__ln, 2);
        $_ENV[trim($__k)] = trim($__v);
    }
}

define('SITE_SMTP_HOST', (string) ($_ENV['SMTP_HOST'] ?? ''));
define('SITE_SMTP_PORT', (int) ($_ENV['SMTP_PORT'] ?? 587));
define('SITE_SMTP_USER', (string) ($_ENV['SMTP_USER'] ?? ''));
define('SITE_SMTP_PASS', (string) ($_ENV['SMTP_PASS'] ?? ''));
define('SITE_SMTP_SECURE', (string) ($_ENV['SMTP_SECURE'] ?? 'tls'));
define('SITE_MAIL_FROM', (string) ($_ENV['MAIL_FROM'] ?? 'noreply@aquaiot.com.br'));
define('SITE_MAIL_FROM_NAME', (string) ($_ENV['MAIL_FROM_NAME'] ?? SITE_NAME));
define('AQUAIOT_V2_VENDOR_AUTOLOAD', __DIR__ . '/public/aquaiot-v2/vendor/autoload.php');
