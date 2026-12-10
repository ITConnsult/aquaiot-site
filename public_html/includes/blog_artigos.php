<?php
declare(strict_types=1);

/**
 * Artigos do blog para listagens (página do blog e "Do blog" na home): os publicados pelo painel
 * (mais novos primeiro, gerados em artigos_publicados.php) seguidos dos artigos fixos.
 *
 * @return list<array{slug:string,title:string,desc:string,date_fmt:string,readtime:string,emoji:string}>
 */
function aquaiot_blog_artigos(): array
{
    $artigos = [
      [
        'slug'     => 'individualizacao-consumo-agua-hidrometro-unico-condominio',
        'title'    => 'Individualização de consumo de água: quando o condomínio só tem um hidrômetro para todos',
        'desc'     => 'Rateio injusto, assembleia tensa e falta de dado: como medir por apartamento e integrar leituras à gestão — solução AquaIOT.',
        'date_fmt' => '10 de maio de 2026',
        'readtime' => '8 min',
        'emoji'    => '📐',
      ],
      [
        'slug'     => 'assembleia-condominio-agua-dados-sindico',
        'title'    => 'Assembleia do condomínio: como apresentar consumo de água com dados (e ganhar credibilidade)',
        'desc'     => 'Roteiro para síndicos, administradoras e síndicos profissionais: o que levar à assembleia, ordem da fala e erros que minam a confiança.',
        'date_fmt' => '12 de maio de 2026',
        'readtime' => '7 min',
        'emoji'    => '📊',
      ],
      [
        'slug'     => 'checklist-gestao-hidrica-mensal-condominio',
        'title'    => 'Checklist mensal de gestão hídrica para síndicos, administradoras e síndicos profissionais',
        'desc'     => 'Rotina em quatro frentes: documentos, reservatórios, bombas e rede interna — para reduzir emergências e custos.',
        'date_fmt' => '5 de maio de 2026',
        'readtime' => '8 min',
        'emoji'    => '✅',
      ],
      [
        'slug'     => 'fatura-agua-cobrada-errada',
        'title'    => 'Fatura de água cobrada a mais? Como identificar erro da concessionária',
        'desc'     => 'Saiba como comparar o consumo cobrado com os dados reais do hidrômetro e contestar cobranças incorretas da concessionária.',
        'date_fmt' => '6 de abril de 2026',
        'readtime' => '6 min',
        'emoji'    => '📄',
      ],
      [
        'slug'     => 'como-detectar-vazamento-condominio',
        'title'    => 'Como detectar vazamento de água em condomínio antes que a conta chegue',
        'desc'     => 'Técnicas automáticas e manuais para identificar vazamentos escondidos em condomínios — e agir antes do prejuízo.',
        'date_fmt' => '31 de março de 2026',
        'readtime' => '6 min',
        'emoji'    => '🔍',
      ],
      [
        'slug'     => 'bomba-dagua-condominio',
        'title'    => 'Bomba d\'água para condomínio: custos, tipos e como evitar troca emergencial',
        'desc'     => 'Entenda quanto custa trocar a bomba, por que elas quebram antes do tempo e como o monitoramento evita surpresas.',
        'date_fmt' => '24 de março de 2026',
        'readtime' => '7 min',
        'emoji'    => '⚡',
      ],
      [
        'slug'     => 'falta-dagua-no-condominio',
        'title'    => 'Falta d\'água no condomínio: causas, responsabilidades e como evitar de vez',
        'desc'     => 'Descubra as principais causas da falta d\'água em condomínios, quem responde por isso e como o monitoramento resolve o problema.',
        'date_fmt' => '17 de março de 2026',
        'readtime' => '7 min',
        'emoji'    => '🚿',
      ],
      [
        'slug'     => 'como-monitorar-reservatorio-condominio',
        'title'    => 'Como monitorar o reservatório do condomínio sem subir no telhado',
        'desc'     => 'Veja como sensores hidrostáticos conectados à internet substituem vistorias manuais e entregam o nível do reservatório em tempo real.',
        'date_fmt' => '10 de março de 2026',
        'readtime' => '6 min',
        'emoji'    => '💧',
      ],
    ];
        $artigosDin = is_file(dirname(__DIR__) . '/public/blog/includes/artigos_publicados.php')
      ? (require dirname(__DIR__) . '/public/blog/includes/artigos_publicados.php')
      : [];
    if (is_array($artigosDin) && $artigosDin !== []) {
      $slugsDin = array_column($artigosDin, 'slug');
      $artigos = array_merge(
        $artigosDin,
        array_values(array_filter($artigos, fn($a) => ! in_array($a['slug'], $slugsDin, true)))
      );
    }
    
    // Artigos que viraram redirecionamento (301) saem das listas, mesmo que o painel regere o índice.
    require_once __DIR__ . '/blog_sitemap.php';
    $blog = dirname(__DIR__) . '/public/blog/';

    return array_values(array_filter($artigos, static fn ($a) => ! aquaiot_blog_is_redirect($blog . $a['slug'] . '/index.php')));
}
