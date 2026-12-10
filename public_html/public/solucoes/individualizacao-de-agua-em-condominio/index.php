<?php
require_once __DIR__ . '/../includes/icones.php';
$meta = [
    'slug'        => 'individualizacao-de-agua-em-condominio',
    'title'       => 'Individualização de água em condomínio: cada apartamento paga o que consome',
    'seo_title'   => 'Individualização de água em condomínio: medição por unidade',
    'seo_marca'   => false,
    'description' => 'Medição de água por apartamento com leitura remota e extrato no app, mesmo com um só hidrômetro. Veja como funciona e o que diz a Lei 13.312/2016.',
    'kicker'      => 'Individualização de consumo',
    'service'     => 'Individualização de consumo de água em condomínios',
    'lead'        => 'Instalamos um medidor em cada unidade, as leituras chegam sozinhas na plataforma e o condomínio passa a ratear a conta pelo volume que cada apartamento realmente usou. Sem leiturista, sem planilha e sem briga em assembleia.',
    'wa_msg'      => 'Olá! Quero um orçamento de individualização de água para o meu condomínio.',
    'faq'         => [
        ['q' => 'Precisa trocar o hidrômetro da concessionária?',
         'a' => 'Não. A conta continua chegando do hidrômetro geral, como hoje. Os medidores individuais ficam dentro do condomínio, um por unidade, e servem para dividir essa conta pelo consumo real de cada apartamento.'],
        ['q' => 'O condomínio é obrigado a individualizar a água?',
         'a' => 'Para edificações novas, sim: a Lei nº 13.312/2016 tornou obrigatória a medição individualizada nos condomínios construídos depois da sua vigência, em julho de 2021. Para prédios mais antigos, a individualização é uma decisão do condomínio, normalmente aprovada em assembleia.'],
        ['q' => 'Quem faz a leitura dos medidores?',
         'a' => 'Ninguém precisa ler. Cada medidor registra o consumo de hora em hora e envia os dados pela rede de celular uma vez por dia para a plataforma AquaIOT. O síndico e a administradora acompanham tudo pelo app e pelo painel web.'],
        ['q' => 'Como fica a cobrança no começo?',
         'a' => 'É possível começar com um período de adaptação em que os extratos por apartamento são apenas informativos. Os moradores veem quanto pagariam pelo próprio consumo antes de a regra valer de fato, o que facilita a aprovação e reduz conflitos.'],
        ['q' => 'O morador consegue ver o próprio consumo?',
         'a' => 'Sim. O morador acessa pelo app AquaIoT o consumo do apartamento dele, o histórico e os extratos. Se discordar de algum valor, pode abrir uma contestação pelo próprio app, que chega ao síndico ou à administradora.'],
    ],
    'artigos'     => [
        ['slug' => 'individualizacao-consumo-agua-hidrometro-unico-condominio', 'title' => 'Quando o condomínio só tem um hidrômetro para todos'],
        ['slug' => 'individualizacao-agua-condominio-medicao-por-unidade-iot', 'title' => 'Como medir o consumo por unidade com IoT'],
        ['slug' => 'iot-dados-agua-assembleia-condominio-rateio-transparencia', 'title' => 'Dados para acabar com as brigas de água na assembleia'],
    ],
];

ob_start();
?>
<h2>O problema do rateio pela fração ideal</h2>
<p>Na maioria dos condomínios a conta de água chega de um único hidrômetro e é dividida pela fração ideal ou em partes iguais. Na prática, o apartamento com uma pessoa que passa o dia fora paga o mesmo que o apartamento com cinco moradores e banho demorado. Isso gera reclamação, discussão em assembleia e um efeito ruim: como ninguém paga pelo que consome, ninguém tem motivo para economizar.</p>
<ul>
  <li>Cobrança que não reflete o uso real de cada unidade;</li>
  <li>Conflitos recorrentes entre moradores e com a gestão;</li>
  <li>Vazamentos dentro dos apartamentos que ninguém percebe, porque o custo é diluído entre todos;</li>
  <li>Falta de histórico confiável para prestar contas.</li>
</ul>

<h2>Como a AquaIOT individualiza a água</h2>
<div class="cards">
  <div class="card"><div class="ico"><?= aquaiot_icone('sinal') ?></div><h3>Medidor em cada unidade</h3><p>Hidrômetro com módulo NB-IoT que envia as leituras pela rede de celular, sem cabos e sem gateway no prédio.</p></div>
  <div class="card"><div class="ico"><?= aquaiot_icone('grafico') ?></div><h3>Leitura automática</h3><p>Consumo registrado de hora em hora e enviado uma vez por dia. O síndico vê o prédio inteiro no painel.</p></div>
  <div class="card"><div class="ico"><?= aquaiot_icone('documento') ?></div><h3>Extrato por apartamento</h3><p>A conta da concessionária é dividida pelo volume medido de cada unidade, com a tarifa e as faixas da concessionária.</p></div>
  <div class="card"><div class="ico"><?= aquaiot_icone('celular') ?></div><h3>App para todos</h3><p>Síndico, administradora e moradores acompanham o consumo e os extratos pelo app AquaIoT.</p></div>
</div>

<h2>O que muda para o síndico</h2>
<ul>
  <li><strong>Fechamento do mês sem planilha:</strong> com a foto ou o PDF da conta da concessionária, a plataforma lê os valores e monta os extratos de todas as unidades.</li>
  <li><strong>Alertas de consumo fora do normal:</strong> o medidor avisa sobre vazamento, consumo anormal, tentativa de fraude e bateria baixa.</li>
  <li><strong>Prestação de contas com dados:</strong> histórico por unidade e por período para levar à assembleia.</li>
  <li><strong>Contestação organizada:</strong> o morador questiona um extrato pelo app e a resposta fica registrada.</li>
</ul>
<div class="destaque"><p><strong>Funciona mesmo com um único hidrômetro na rua.</strong> A concessionária continua cobrando o condomínio como hoje. A individualização acontece dentro do prédio, na divisão da conta.</p></div>

<h2>Como é a implantação</h2>
<ol class="passos">
  <li><strong>Levantamento:</strong> visitamos o condomínio, avaliamos a tubulação de cada unidade e dimensionamos os medidores por torre e apartamento.</li>
  <li><strong>Instalação:</strong> cada medidor recebe uma etiqueta com QR Code. O instalador lê o QR, confere a unidade e registra a instalação com foto e leitura do visor.</li>
  <li><strong>Validação:</strong> acompanhamos as primeiras comunicações até todos os medidores estarem enviando.</li>
  <li><strong>Aceite do síndico:</strong> com tudo comunicando, o síndico confere a lista de unidades e dá o aceite digital pelo app.</li>
  <li><strong>Operação:</strong> leituras, extratos e alertas passam a rodar todo mês, com suporte da nossa equipe.</li>
</ol>

<h2>Para quais condomínios faz sentido</h2>
<p>Para condomínios residenciais que querem encerrar a discussão do rateio com dados reais, para construtoras que precisam entregar o prédio com medição individual e para administradoras que cuidam de vários condomínios e querem padronizar o fechamento do mês. Veja também a <a href="/solucoes/medidor-de-agua-individual-nb-iot/">ficha técnica do medidor NB-IoT</a>.</p>
<?php
$content = ob_get_clean();
require dirname(__DIR__) . '/includes/layout.php';
