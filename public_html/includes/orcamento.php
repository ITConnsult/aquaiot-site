<?php
declare(strict_types=1);

/**
 * Orçamento rápido (/orcamento/): opções do assistente, estimativa e resumo.
 * A página e o envio usam as mesmas definições, para o texto do WhatsApp e o do e-mail baterem.
 */

/** @return array<string, array<string, string>> */
function aquaiot_orcamento_opcoes(): array
{
    return [
        'servicos' => [
            'agua'         => 'Individualização de água',
            'gas'          => 'Medição individual de gás',
            'reservatorio' => 'Monitoramento de reservatório',
            'bombas'       => 'Monitoramento de bombas',
        ],
        'perfil' => [
            'sindico'        => 'Síndico(a)',
            'administradora' => 'Administradora',
            'construtora'    => 'Construtora / incorporadora',
            'morador'        => 'Morador(a)',
            'outro'          => 'Outro',
        ],
        'hidrometro' => [
            'nao'     => 'Não, só o da rua',
            'parcial' => 'Alguns apartamentos',
            'sim'     => 'Sim, todos',
            'naosei'  => 'Não sei',
        ],
        'entradas' => [
            '1'      => '1',
            '2'      => '2',
            '3'      => '3 ou mais',
            'naosei' => 'Não sei',
        ],
        'prazo' => [
            'agora'     => 'O quanto antes',
            '3meses'    => 'Nos próximos 3 meses',
            'pesquisa'  => 'Só pesquisando',
        ],
    ];
}

/**
 * Mensalidade aproximada da individualização de água (só água: o resto é sob consulta).
 *
 * @param  array<string, mixed> $d
 * @return array{medidores:int, valor:float, minimo:bool}|null
 */
function aquaiot_orcamento_estimativa(array $d): ?array
{
    if (! in_array('agua', (array) ($d['servicos'] ?? []), true) || (int) ($d['aptos'] ?? 0) < 1) {
        return null;
    }
    $entradas = (string) ($d['entradas'] ?? 'naosei');
    $porApto = ctype_digit($entradas) ? (int) $entradas : 1;
    $medidores = (int) $d['aptos'] * $porApto;
    if ($medidores <= (int) ORCAMENTO_MEDIDORES_MINIMO) {
        return null; // condomínio pequeno: mensalidade sob consulta
    }
    $valor = $medidores * (float) ORCAMENTO_VALOR_MEDIDOR;

    // "3 ou mais" ou "não sei": o número real pode ser maior.
    return ['medidores' => $medidores, 'valor' => $valor, 'minimo' => $entradas === '3' || $entradas === 'naosei'];
}

function aquaiot_orcamento_reais(float $v): string
{
    return 'R$ ' . number_format($v, 2, ',', '.');
}

/**
 * Linhas do resumo (as mesmas no WhatsApp e no e-mail).
 *
 * @param  array<string, mixed> $d
 * @return list<string>
 */
function aquaiot_orcamento_resumo(array $d): array
{
    $o = aquaiot_orcamento_opcoes();
    $serv = array_map(static fn (string $s): string => $o['servicos'][$s] ?? $s, (array) $d['servicos']);
    $l = [];
    $l[] = 'Serviços: ' . implode(', ', $serv);
    $l[] = 'Sou: ' . ($o['perfil'][$d['perfil']] ?? '-');
    $cond = trim((string) $d['condominio']);
    $cid = trim((string) $d['cidade']);
    if ($cond !== '' || $cid !== '') {
        $l[] = 'Condomínio: ' . trim($cond . ($cond !== '' && $cid !== '' ? ' – ' : '') . $cid);
    }
    $l[] = 'Tamanho: ' . (int) $d['aptos'] . ' apartamento(s) em ' . (int) $d['blocos'] . ' bloco(s)/torre(s)';
    if (in_array('agua', (array) $d['servicos'], true)) {
        $l[] = 'Hidrômetro individual hoje: ' . ($o['hidrometro'][$d['hidrometro']] ?? '-');
        $l[] = 'Entradas de água por apartamento: ' . ($o['entradas'][$d['entradas']] ?? '-');
    }
    if (in_array('reservatorio', (array) $d['servicos'], true)) {
        $l[] = 'Reservatórios: ' . (int) $d['reservatorios'];
    }
    if (in_array('bombas', (array) $d['servicos'], true)) {
        $l[] = 'Bombas: ' . (int) $d['bombas'];
    }
    $l[] = 'Prazo: ' . ($o['prazo'][$d['prazo']] ?? '-');
    $e = aquaiot_orcamento_estimativa($d);
    if ($e) {
        $l[] = 'Mensalidade aproximada vista no site: ' . ($e['minimo'] ? 'a partir de ' : '') . aquaiot_orcamento_reais($e['valor'])
            . '/mês (' . $e['medidores'] . ' medidores de água)';
    } elseif (in_array('agua', (array) $d['servicos'], true)) {
        $l[] = 'Mensalidade: sob consulta (até ' . (int) ORCAMENTO_MEDIDORES_MINIMO . ' medidores)';
    }
    $l[] = 'Hidrômetros/equipamentos e instalação: valor após a visita técnica';

    return $l;
}

/**
 * Valida e normaliza o pedido. Devolve [dados, erro].
 *
 * @param  array<string, mixed> $in
 * @return array{0: array<string, mixed>|null, 1: string|null}
 */
function aquaiot_orcamento_validar(array $in): array
{
    $o = aquaiot_orcamento_opcoes();
    $txt = static fn (string $k, int $max): string => mb_substr(trim(preg_replace('/\s+/u', ' ', strip_tags((string) ($in[$k] ?? ''))) ?? ''), 0, $max);
    $int = static fn (string $k, int $min, int $max): int => max($min, min($max, (int) ($in[$k] ?? 0)));
    $opt = static fn (string $k, string $lista): string => array_key_exists((string) ($in[$k] ?? ''), $o[$lista]) ? (string) $in[$k] : '';

    $servicos = array_values(array_intersect(array_keys($o['servicos']), array_map('strval', (array) ($in['servicos'] ?? []))));
    $d = [
        'protocolo'     => preg_match('/^ORC-\d{6}-[A-Z0-9]{4}$/', (string) ($in['protocolo'] ?? '')) ? (string) $in['protocolo'] : '',
        'servicos'      => $servicos,
        'perfil'        => $opt('perfil', 'perfil'),
        'aptos'         => $int('aptos', 0, 5000),
        'blocos'        => $int('blocos', 1, 200),
        'hidrometro'    => $opt('hidrometro', 'hidrometro'),
        'entradas'      => $opt('entradas', 'entradas'),
        'reservatorios' => $int('reservatorios', 0, 50),
        'bombas'        => $int('bombas', 0, 50),
        'prazo'         => $opt('prazo', 'prazo'),
        'nome'          => $txt('nome', 80),
        'condominio'    => $txt('condominio', 120),
        'cidade'        => $txt('cidade', 80),
        'whatsapp'      => preg_replace('/\D/', '', (string) ($in['whatsapp'] ?? '')) ?? '',
        'email'         => trim((string) ($in['email'] ?? '')),
        'origem'        => $txt('origem', 200),
    ];

    if ($d['protocolo'] === '' || $servicos === [] || $d['perfil'] === '' || $d['prazo'] === '') {
        return [null, 'Pedido incompleto.'];
    }
    if ($d['aptos'] < 1) {
        return [null, 'Informe o número de apartamentos.'];
    }
    if (mb_strlen($d['nome']) < 2) {
        return [null, 'Informe seu nome.'];
    }
    if (strlen($d['whatsapp']) < 10 || strlen($d['whatsapp']) > 13) {
        return [null, 'WhatsApp inválido.'];
    }
    if ($d['email'] !== '' && ! filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
        return [null, 'E-mail inválido.'];
    }

    return [$d, null];
}
