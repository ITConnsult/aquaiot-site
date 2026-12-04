<?php
require_once __DIR__ . '/../includes/icones.php';
$meta = [
    'slug'        => 'monitoramento-de-bombas-dagua',
    'title'       => 'Monitoramento de bombas d\'água: saiba na hora quando uma bomba falha',
    'seo_title'   => 'Monitoramento de bombas d\'água para condomínios',
    'description' => 'Estado das bombas de recalque em tempo real no app, alerta de falha elétrica e de surto, junto com o nível dos reservatórios. Evite falta d\'água por bomba parada sem ninguém perceber.',
    'kicker'      => 'Bombas de recalque',
    'service'     => 'Monitoramento remoto de bombas d\'água em condomínios',
    'lead'        => 'Uma bomba parada só é percebida quando o reservatório já secou. Ligamos o painel das bombas à plataforma AquaIOT para que o síndico e a manutenção vejam o estado de cada bomba e sejam avisados assim que algo der errado.',
    'wa_msg'      => 'Olá! Quero um orçamento de monitoramento de bombas d\'água para o meu condomínio.',
    'faq'         => [
        ['q' => 'Quantas bombas o sistema acompanha?',
         'a' => 'O equipamento acompanha até três bombas por sistema, o que cobre a configuração mais comum de bomba principal e reserva no recalque.'],
        ['q' => 'Que tipo de problema gera alerta?',
         'a' => 'Falha elétrica informada pelo painel da bomba e surto elétrico. Os dois geram aviso imediato por notificação no app e pelo WhatsApp para as pessoas cadastradas.'],
        ['q' => 'Precisa trocar as bombas ou o quadro elétrico?',
         'a' => 'Não. O equipamento é ligado ao sistema elétrico das bombas que já existem. Na visita técnica avaliamos o quadro e indicamos qualquer ajuste necessário antes da instalação.'],
        ['q' => 'Dá para saber se a bomba está ligando demais?',
         'a' => 'Sim. Como o nível dos reservatórios também é acompanhado, um esvaziamento mais rápido que o normal, sinal comum de vazamento, aparece no histórico e nos alertas de consumo fora do padrão.'],
    ],
    'artigos'     => [
        ['slug' => 'bomba-dagua-condominio', 'title' => 'Bomba d\'água no condomínio: custos e como evitar emergências'],
        ['slug' => 'falta-dagua-no-condominio', 'title' => 'Falta d\'água no condomínio: causas e como evitar'],
    ],
];

ob_start();
?>
<h2>O custo de uma bomba parada</h2>
<p>Quando a bomba de recalque para, o reservatório superior começa a esvaziar e ninguém percebe até faltar água nos apartamentos. Aí entram o atendimento de emergência, a troca às pressas e a reclamação dos moradores. Muitas dessas paradas começam com um problema elétrico que poderia ter sido visto antes.</p>

<h2>O que você acompanha</h2>
<div class="cards">
  <div class="card"><div class="ico"><?= aquaiot_icone('ligado') ?></div><h3>Estado de cada bomba</h3><p>Veja no celular, a qualquer hora, como estão as bombas do prédio.</p></div>
  <div class="card"><div class="ico"><?= aquaiot_icone('chave') ?></div><h3>Alerta de falha elétrica</h3><p>Quando o painel da bomba indica falha, o aviso chega na hora para quem precisa agir.</p></div>
  <div class="card"><div class="ico"><?= aquaiot_icone('raio') ?></div><h3>Alerta de surto</h3><p>Surto elétrico detectado gera aviso para desligar e verificar a proteção.</p></div>
  <div class="card"><div class="ico"><?= aquaiot_icone('gota') ?></div><h3>Nível dos reservatórios</h3><p>O mesmo equipamento mostra o nível da caixa, para cruzar bomba e água disponível.</p></div>
</div>

<h2>Manutenção preventiva com dados</h2>
<ul>
  <li><strong>Histórico de falhas:</strong> cada alerta fica registrado, com data e hora, para a empresa de manutenção.</li>
  <li><strong>Menos visitas de rotina:</strong> o zelador não precisa descer à casa de máquinas para conferir se está tudo funcionando.</li>
  <li><strong>Avisos para as pessoas certas:</strong> síndico, zelador e manutenção recebem cada tipo de alerta conforme a configuração do condomínio.</li>
</ul>
<div class="destaque"><p><strong>Melhor em conjunto.</strong> O monitoramento de bombas é instalado junto com o <a href="/solucoes/monitoramento-de-reservatorio/">monitoramento de reservatório</a>, no mesmo equipamento e no mesmo app.</p></div>
<?php
$content = ob_get_clean();
require dirname(__DIR__) . '/includes/layout.php';
