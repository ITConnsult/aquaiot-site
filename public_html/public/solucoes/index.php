<?php
require_once __DIR__ . '/includes/icones.php';
$meta = [
    'slug'        => '',
    'title'       => 'Soluções AquaIOT para a gestão de água em condomínios',
    'seo_title'   => 'Soluções de telemetria de água para condomínios',
    'description' => 'Individualização de água por apartamento, medidor NB-IoT, monitoramento de reservatórios e bombas e análise da conta de água com IA, tudo no mesmo app para síndicos e administradoras.',
    'kicker'      => 'Soluções',
    'lead'        => 'Medição, alertas e cobrança justa na mesma plataforma. Escolha por onde começar: cada solução funciona sozinha e todas conversam entre si no app AquaIoT.',
    'artigos'     => [
        ['slug' => 'checklist-gestao-hidrica-mensal-condominio', 'title' => 'Checklist mensal de gestão hídrica'],
        ['slug' => 'assembleia-condominio-agua-dados-sindico', 'title' => 'Como apresentar o consumo de água na assembleia'],
    ],
];

require_once __DIR__ . '/includes/servicos.php';

ob_start();
?>
<h2>Escolha a solução</h2>
<div class="cards">
  <?php foreach (aquaiot_servicos() as $s): ?>
  <a class="card" href="/solucoes/<?= htmlspecialchars($s['slug']) ?>/" style="text-decoration:none">
    <div class="ico"><?= aquaiot_icone($s['icone']) ?></div>
    <h3><?= htmlspecialchars($s['nome']) ?></h3>
    <p><?= htmlspecialchars($s['resumo']) ?></p>
  </a>
  <?php endforeach; ?>
</div>

<h2>Uma plataforma só</h2>
<p>Síndicos, administradoras e moradores usam o mesmo app AquaIoT. A gestão acompanha reservatórios, bombas e o consumo de cada unidade, recebe os alertas e fecha o mês com os extratos prontos. O morador vê o próprio consumo e o próprio extrato.</p>
<ul>
  <li><strong>Para síndicos:</strong> menos surpresa com falta d'água e contas, e dados para a assembleia.</li>
  <li><strong>Para administradoras:</strong> vários condomínios no mesmo painel e fechamento do mês padronizado.</li>
  <li><strong>Para construtoras:</strong> medição individualizada pronta para a entrega do empreendimento.</li>
</ul>
<?php
$content = ob_get_clean();
require __DIR__ . '/includes/layout.php';
