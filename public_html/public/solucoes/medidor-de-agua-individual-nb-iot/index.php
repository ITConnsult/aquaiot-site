<?php
require_once __DIR__ . '/../includes/icones.php';
$meta = [
    'slug'        => 'medidor-de-agua-individual-nb-iot',
    'title'       => 'Medidor de água individual NB-IoT: leitura remota sem cabos e sem gateway',
    'seo_title'   => 'Medidor de água individual NB-IoT — ficha técnica',
    'description' => 'Hidrômetro volumétrico com módulo NB-IoT/LTE-M para medição individual em condomínios: leituras hora a hora, envio pela rede celular, bateria de até 10 anos e IP68. Ficha técnica e dimensões.',
    'kicker'      => 'Medidor e ficha técnica',
    'service'     => 'Medidor de água individual com telemetria NB-IoT',
    'lead'        => 'O medidor que usamos na individualização é um hidrômetro volumétrico com um módulo de comunicação celular acoplado. Ele mede, guarda as leituras de hora em hora e envia tudo para a plataforma, sem fio, sem gateway e sem leiturista.',
    'wa_msg'      => 'Olá! Quero saber mais sobre o medidor individual NB-IoT da AquaIOT.',
    'faq'         => [
        ['q' => 'O que é NB-IoT?',
         'a' => 'NB-IoT (Narrowband IoT) e LTE-M são tecnologias da rede de celular feitas para equipamentos que enviam poucos dados e precisam durar anos na bateria. O medidor tem um chip próprio e manda as leituras direto pela operadora, sem depender do Wi-Fi do prédio nem de um concentrador.'],
        ['q' => 'Precisa de energia elétrica ou internet no local?',
         'a' => 'Não. O módulo funciona com bateria de lítio e supercapacitor, com vida útil de até 10 anos, e comunica pela rede celular. Basta haver sinal de celular no ponto de instalação, o que verificamos no levantamento.'],
        ['q' => 'De quanto em quanto tempo as leituras chegam?',
         'a' => 'O medidor registra o consumo de hora em hora e, por padrão, envia o pacote de leituras uma vez a cada 24 horas. O intervalo de envio é configurável.'],
        ['q' => 'O medidor detecta vazamento?',
         'a' => 'O módulo tem alarmes de vazamento, consumo anormal, fraude e bateria. Na plataforma AquaIOT esses alarmes viram alertas para o síndico, junto com a análise do histórico de cada unidade.'],
        ['q' => 'Pode ser instalado em qualquer posição?',
         'a' => 'Sim. O hidrômetro pode ser instalado em todas as posições mantendo as características metrológicas, o que facilita a instalação em shafts e espaços apertados.'],
    ],
    'artigos'     => [
        ['slug' => 'individualizacao-agua-condominio-medicao-por-unidade-iot', 'title' => 'Como medir o consumo por unidade com IoT'],
        ['slug' => 'monitoramento-inteligente-detectar-vazamentos-ocultos-condominio', 'title' => 'Como detectar vazamentos ocultos a tempo'],
    ],
];

$hidrometro = [
    'Tecnologia' => 'Volumétrico de pistão rotativo, para água fria',
    'Diâmetro nominal' => 'DN15 a DN25',
    'Vazão Q3' => '2,5 m³/h (DN15 e DN20) · 4 m³/h (DN20) · 6,3 m³/h (DN25)',
    'Início de funcionamento' => '0,5 L/h',
    'Certificação MID' => 'Range máx. 800',
    'Posição de instalação' => 'Todas, mantendo as características metrológicas',
    'Proteção magnética' => 'Classe III',
    'Relojoaria' => 'Selada cobre/vidro IP68, giratória 360°',
    'Corpo' => 'Composite reforçado (opcional em latão)',
    'Emissor de pulso' => 'Pré-equipado, 1 pulso = 1 litro',
];
$modulo = [
    'Comunicação' => 'LTE-M (LTE Cat.M1) / NB-IoT (LTE Cat NB1-NB2)',
    'Bandas suportadas' => 'B1 / B3 / B28',
    'Chip' => 'MFF2',
    'Envio dos dados' => 'A cada 24 horas, configurável',
    'Registro de leituras' => 'Hora a hora',
    'Fonte de energia' => 'Supercapacitor e bateria de lítio de 3,6 V',
    'Vida útil da bateria' => 'Até 10 anos',
    'Grau de proteção' => 'IP68',
    'Temperatura operacional' => '−25 °C a +70 °C',
    'Homologação' => 'Anatel',
    'Configuração' => 'Aplicativo de celular e/ou porta óptica',
    'Alarmes' => 'Fraude, bateria, vazamento, consumo anormal',
    'Dimensões do módulo (mm)' => 'Ø85 · altura 117 · largura 82',
];
$tabela = static function (array $linhas): string {
    $h = '<table class="ficha"><tbody>';
    foreach ($linhas as $k => $v) {
        $h .= '<tr><th scope="row">' . htmlspecialchars($k) . '</th><td>' . htmlspecialchars($v) . '</td></tr>';
    }
    return $h . '</tbody></table>';
};

ob_start();
?>
<h2>Por que um medidor com comunicação celular</h2>
<div class="cards">
  <div class="card"><div class="ico"><?= aquaiot_icone('sinal') ?></div><h3>Sem gateway</h3><p>Cada medidor fala direto com a rede da operadora. Não há concentrador para instalar nem para dar manutenção.</p></div>
  <div class="card"><div class="ico"><?= aquaiot_icone('bateria') ?></div><h3>Até 10 anos de bateria</h3><p>Sem tomada e sem fiação até o shaft. O módulo funciona com bateria de lítio e supercapacitor.</p></div>
  <div class="card"><div class="ico"><?= aquaiot_icone('relogio') ?></div><h3>Leitura hora a hora</h3><p>O histórico por hora mostra consumo noturno, picos e vazamentos que a leitura mensal não revela.</p></div>
  <div class="card"><div class="ico"><?= aquaiot_icone('escudo') ?></div><h3>IP68 e antifraude</h3><p>Relojoaria selada, proteção magnética classe III e alarme de fraude no módulo.</p></div>
</div>

<h2>Dimensões</h2>
<div class="fotos">
  <figure><img src="/image/medidor-nb/hidrometro-frontal.webp" width="509" height="900" loading="lazy" alt="Hidrômetro visto de frente, sem as conexões"><figcaption>Hidrômetro: 11,5 cm de ponta a ponta das roscas</figcaption></figure>
  <figure><img src="/image/medidor-nb/conjunto-lateral.webp" width="844" height="900" loading="lazy" alt="Hidrômetro com o módulo NB-IoT visto de lado"><figcaption>Conjunto com módulo: 15 cm de altura e 13 cm de largura</figcaption></figure>
  <figure><img src="/image/medidor-nb/conjunto-conexoes.webp" width="342" height="1000" loading="lazy" alt="Hidrômetro com as conexões instaladas nas duas pontas"><figcaption>Com as conexões: 20 cm de altura total</figcaption></figure>
</div>

<h2>Ficha técnica do hidrômetro</h2>
<?= $tabela($hidrometro) ?>

<h2>Ficha técnica do módulo de comunicação</h2>
<?= $tabela($modulo) ?>

<h2>Como ele se encaixa na plataforma</h2>
<p>As leituras chegam à plataforma AquaIOT, onde viram consumo diário por apartamento, alertas e extratos para o rateio da conta. Cada medidor sai de fábrica com uma etiqueta com QR Code: na instalação, o técnico lê o código, confere a unidade e registra a foto do relógio instalado. Saiba mais na página de <a href="/solucoes/individualizacao-de-agua-em-condominio/">individualização de água em condomínio</a>.</p>
<div class="destaque"><p><strong>Antes de instalar, medimos o sinal.</strong> No levantamento conferimos a cobertura de celular nos pontos onde os medidores vão ficar.</p></div>
<?php
$content = ob_get_clean();
require dirname(__DIR__) . '/includes/layout.php';
