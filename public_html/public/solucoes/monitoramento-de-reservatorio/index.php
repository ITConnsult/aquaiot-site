<?php
require_once __DIR__ . '/../includes/icones.php';
$meta = [
    'slug'        => 'monitoramento-de-reservatorio',
    'title'       => 'Monitoramento de reservatório de água: o nível da caixa no celular, com alerta antes de faltar',
    'seo_title'   => 'Monitoramento de reservatório de água para condomínios',
    'description' => 'Sensor de nível nos reservatórios superior e inferior, nível em tempo real no app e alertas por notificação e WhatsApp antes da falta d\'água, de transbordamento e de vazamento noturno.',
    'kicker'      => 'Reservatórios',
    'service'     => 'Monitoramento remoto de reservatórios de água',
    'lead'        => 'Trocamos a boia e a vistoria no telhado por sensores de nível ligados à internet. O síndico e o zelador veem quanto há em cada reservatório a qualquer hora e recebem um aviso antes de o prédio ficar sem água.',
    'wa_msg'      => 'Olá! Quero um orçamento de monitoramento de reservatório para o meu condomínio.',
    'faq'         => [
        ['q' => 'Que sensor é instalado no reservatório?',
         'a' => 'Usamos sondas hidrostáticas, que medem o nível pela pressão da coluna de água. Elas ficam submersas no reservatório e não dependem de boias mecânicas, que travam e desgastam com o tempo.'],
        ['q' => 'Quem recebe os alertas?',
         'a' => 'As pessoas que o condomínio definir: síndico, zelador, administradora ou equipe de manutenção. Os alertas chegam por notificação no app e também podem ir pelo WhatsApp.'],
        ['q' => 'Funciona com reservatório superior e inferior?',
         'a' => 'Sim. Cada reservatório tem os próprios níveis de aviso, de alerta crítico e de transbordo, configurados de acordo com o tamanho e o uso de cada um.'],
        ['q' => 'E se a internet do prédio cair?',
         'a' => 'A plataforma percebe quando o equipamento para de enviar dados e avisa que o sistema está sem comunicação. Assim a falta de informação não é confundida com reservatório cheio.'],
    ],
    'artigos'     => [
        ['slug' => 'como-monitorar-reservatorio-condominio', 'title' => 'Como monitorar o reservatório sem subir no telhado'],
        ['slug' => 'falta-dagua-no-condominio', 'title' => 'Falta d\'água no condomínio: causas e como evitar'],
        ['slug' => 'monitoramento-reservatorio-sem-subir-telhado-sensores-alertas-painel-sindicos', 'title' => 'Guia passo a passo do monitoramento de reservatório'],
    ],
];

ob_start();
?>
<h2>Por que monitorar o reservatório</h2>
<p>Falta d'água no condomínio quase nunca acontece de repente. Antes, a bomba parou, a boia travou ou um vazamento esvaziou a caixa durante a madrugada. Sem medição, quem descobre é o morador, com a torneira seca. Com o nível acompanhado em tempo real, a gestão age antes.</p>

<h2>O que o sistema acompanha</h2>
<div class="cards">
  <div class="card"><div class="ico"><?= aquaiot_icone('grafico') ?></div><h3>Nível em tempo real</h3><p>Percentual e volume de cada reservatório no app e no painel web, de qualquer lugar.</p></div>
  <div class="card"><div class="ico"><?= aquaiot_icone('sino') ?></div><h3>Aviso e alerta crítico</h3><p>Dois níveis de alerta antes de o reservatório secar, para dar tempo de agir.</p></div>
  <div class="card"><div class="ico"><?= aquaiot_icone('onda') ?></div><h3>Transbordamento</h3><p>Aviso quando o nível passa do limite e a água começa a ser desperdiçada no ladrão.</p></div>
  <div class="card"><div class="ico"><?= aquaiot_icone('lua') ?></div><h3>Vazamento noturno</h3><p>Queda de nível na madrugada, quando quase ninguém usa água, é sinal de vazamento.</p></div>
  <div class="card"><div class="ico"><?= aquaiot_icone('tendencia') ?></div><h3>Consumo fora do padrão</h3><p>Dias com consumo muito acima do normal geram alerta automático.</p></div>
  <div class="card"><div class="ico"><?= aquaiot_icone('sinal') ?></div><h3>Sem comunicação</h3><p>Se o equipamento ou a internet do prédio cair, o sistema avisa.</p></div>
</div>

<h2>Como é a instalação</h2>
<ol class="passos">
  <li><strong>Visita técnica:</strong> avaliamos os reservatórios, o quadro das bombas e a conexão de internet disponível.</li>
  <li><strong>Instalação dos sensores:</strong> sondas hidrostáticas nos reservatórios e ligação com o sistema elétrico das bombas.</li>
  <li><strong>Configuração:</strong> definimos os níveis de alerta, quem recebe cada aviso e os acessos do síndico, do zelador e da administradora.</li>
  <li><strong>Acompanhamento:</strong> o histórico fica na nuvem e vira relatório para a gestão e para a assembleia.</li>
</ol>
<div class="destaque"><p><strong>Junto com as bombas.</strong> O mesmo equipamento acompanha o estado das bombas de recalque. Veja o <a href="/solucoes/monitoramento-de-bombas-dagua/">monitoramento de bombas</a>.</p></div>

<h2>Para quem é</h2>
<p>Para condomínios que já passaram por falta d'água, para síndicos profissionais e administradoras que cuidam de vários prédios e não podem subir no telhado de cada um, e para quem quer histórico de consumo para negociar a conta com a concessionária.</p>
<?php
$content = ob_get_clean();
require dirname(__DIR__) . '/includes/layout.php';
