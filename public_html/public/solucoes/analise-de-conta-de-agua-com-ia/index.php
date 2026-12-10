<?php
require_once __DIR__ . '/../includes/icones.php';
$meta = [
    'slug'        => 'analise-de-conta-de-agua-com-ia',
    'title'       => 'Análise da conta de água com inteligência artificial: descubra se a cobrança está certa',
    'seo_title'   => 'Análise da conta de água do condomínio com IA',
    'description' => 'Envie a foto ou o PDF da fatura da CASAN, Sabesp ou outra concessionária: a IA compara com o consumo medido e aponta cobrança errada.',
    'kicker'      => 'Inteligência artificial',
    'service'     => 'Análise de faturas de água com inteligência artificial',
    'lead'        => 'A fatura da concessionária costuma ser aceita sem conferência. Com a AquaIOT, a conta da CASAN, Sabesp, Copasa, Cagece, SAAE ou de outra concessionária é lida pela IA e comparada com o que os sensores do prédio realmente mediram, e o síndico fica sabendo quando algo não bate.',
    'wa_msg'      => 'Olá! Quero saber mais sobre a análise da conta de água com IA da AquaIOT.',
    'faq'         => [
        ['q' => 'Como envio a conta?',
         'a' => 'Pelo app ou pelo painel: basta tirar uma foto da fatura ou enviar o PDF. A IA identifica o período, o consumo e os valores cobrados, e você confere antes de confirmar.'],
        ['q' => 'O que acontece se a conta não bater com a medição?',
         'a' => 'A análise mostra a diferença entre o volume cobrado e o volume medido no período. Com esse dado em mãos, o síndico pode pedir revisão à concessionária ou investigar um vazamento.'],
        ['q' => 'A IA substitui a conferência do síndico?',
         'a' => 'Não. Ela faz a leitura e a comparação, que tomam tempo, e aponta o que merece atenção. A decisão de contestar a conta ou de chamar a manutenção continua com a gestão do condomínio.'],
        ['q' => 'Serve para condomínio com individualização?',
         'a' => 'Sim. Nesses condomínios a leitura da fatura já alimenta o fechamento do mês: com a conta lida, a plataforma monta os extratos de cada apartamento pelo consumo medido.'],
    ],
    'artigos'     => [
        ['slug' => 'fatura-agua-cobrada-errada', 'title' => 'Fatura de água cobrada a mais? Como identificar o erro'],
        ['slug' => 'checklist-gestao-hidrica-mensal-condominio', 'title' => 'Checklist mensal de gestão hídrica'],
    ],
];

ob_start();
?>
<h2>Por que conferir a conta de água</h2>
<p>Leitura estimada, hidrômetro com defeito, mudança de faixa tarifária e vazamentos que aumentam o consumo aos poucos são causas comuns de contas mais altas. Sem um dado independente, o condomínio não tem como saber se pagou o que deveria.</p>

<h2>O que a análise faz</h2>
<div class="cards">
  <div class="card"><div class="ico"><?= aquaiot_icone('documento') ?></div><h3>Lê a fatura</h3><p>Foto ou PDF: a IA extrai período, consumo e valores da conta da concessionária.</p></div>
  <div class="card"><div class="ico"><?= aquaiot_icone('balanca') ?></div><h3>Compara com a medição</h3><p>Detecta divergências entre o consumo cobrado e o consumo medido pelos sensores.</p></div>
  <div class="card"><div class="ico"><?= aquaiot_icone('lupa') ?></div><h3>Avalia risco de vazamento</h3><p>Usa o histórico do prédio para apontar consumo que indica perda oculta.</p></div>
  <div class="card"><div class="ico"><?= aquaiot_icone('lampada') ?></div><h3>Sugere ações</h3><p>Recomendações para reduzir o consumo de água e de energia das bombas, e ajuste dos níveis do reservatório.</p></div>
</div>

<h2>No fechamento do mês</h2>
<ol class="passos">
  <li><strong>A conta chega:</strong> o síndico ou a administradora fotografa a fatura no app.</li>
  <li><strong>A IA lê e confere:</strong> os campos aparecem preenchidos para revisão, com o comparativo com a medição.</li>
  <li><strong>Extratos prontos:</strong> nos condomínios com <a href="/solucoes/individualizacao-de-agua-em-condominio/">individualização</a>, a plataforma divide a conta pelo consumo de cada apartamento.</li>
  <li><strong>Envio aos moradores:</strong> cada morador vê o próprio extrato no app e pode abrir uma contestação se discordar.</li>
</ol>
<div class="destaque"><p><strong>A IA precisa de dados de verdade.</strong> A comparação usa o consumo medido pelos sensores da AquaIOT, de reservatório ou de cada unidade, e por isso faz parte da plataforma, não é um serviço avulso.</p></div>
<?php
$content = ob_get_clean();
require dirname(__DIR__) . '/includes/layout.php';
