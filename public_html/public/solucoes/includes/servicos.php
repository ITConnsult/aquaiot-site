<?php
declare(strict_types=1);

/**
 * Páginas de serviço do site (/solucoes/{slug}/): menu lateral, página-índice e sitemap.
 *
 * @return list<array{slug: string, nome: string, resumo: string, icone: string}>
 */
function aquaiot_servicos(): array
{
    return [
        ['slug' => 'individualizacao-de-agua-em-condominio', 'nome' => 'Individualização de água', 'icone' => 'predio',
         'resumo' => 'Medição por apartamento e rateio pelo consumo real, mesmo com um único hidrômetro na rua.'],
        ['slug' => 'medidor-de-agua-individual-nb-iot', 'nome' => 'Medidor individual NB-IoT', 'icone' => 'sinal',
         'resumo' => 'Hidrômetro com módulo celular: leitura remota sem cabos e sem gateway no prédio.'],
        ['slug' => 'monitoramento-de-reservatorio', 'nome' => 'Monitoramento de reservatório', 'icone' => 'gota',
         'resumo' => 'Nível da caixa d\'água no celular, com alerta antes de faltar água ou transbordar.'],
        ['slug' => 'monitoramento-de-bombas-dagua', 'nome' => 'Monitoramento de bombas', 'icone' => 'ligado',
         'resumo' => 'Status das bombas em tempo real e aviso quando algo para de funcionar.'],
        ['slug' => 'analise-de-conta-de-agua-com-ia', 'nome' => 'Análise da conta de água com IA', 'icone' => 'brilho',
         'resumo' => 'A IA lê a fatura da concessionária e compara com o consumo medido.'],
    ];
}
