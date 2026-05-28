<?php
/**
 * 1) Adiciona titulo_template / corpo_template em aq_alertas_politica (se ainda não existirem).
 * 2) Opcional: preenche templates globais (sistema_codigo=0) para identificação rápida no push/WA.
 *
 * CLI (na raiz do projeto ou com caminho absoluto):
 *   php deploy/run_alertas_politica_mensagens_migration.php
 *   php deploy/run_alertas_politica_mensagens_migration.php --no-seed   (só colunas, sem UPDATE dos textos globais)
 *
 * Lê DB_* de public_html/private/.env (igual a outros scripts em deploy/).
 */
declare(strict_types=1);

$noSeed = in_array('--no-seed', $argv ?? [], true);

$base    = dirname(__DIR__);
$envFile = $base . '/public_html/private/.env';
if (!is_readable($envFile)) {
    fwrite(STDERR, "Ficheiro .env não encontrado ou ilegível: {$envFile}\n");
    exit(1);
}

$env = [];
foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
    $line = trim($line);
    if ($line === '' || $line[0] === '#' || !str_contains($line, '=')) {
        continue;
    }
    [$k, $v] = explode('=', $line, 2);
    $env[trim($k)] = trim($v);
}

$dbName = $env['DB_NAME'] ?? '';
$dbUser = $env['DB_USER'] ?? '';
$dbPass = $env['DB_PASS'] ?? '';
if ($dbName === '' || $dbUser === '') {
    fwrite(STDERR, "DB_NAME / DB_USER em falta no .env\n");
    exit(1);
}

$hosts = array_values(array_unique(array_filter([
    $env['DB_HOST'] ?? 'localhost',
    '127.0.0.1',
])));

$pdo = null;
$lastErr = '';
foreach ($hosts as $host) {
    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', $host, $dbName);
    try {
        $pdo = new PDO($dsn, $dbUser, $dbPass, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        fwrite(STDOUT, "Ligado a {$host} / {$dbName}\n");
        break;
    } catch (PDOException $e) {
        $lastErr = $e->getMessage();
    }
}
if (!$pdo) {
    fwrite(STDERR, "Falha de ligação à BD: {$lastErr}\n");
    exit(1);
}

function aquaiot_deploy_tem_tabela_politica(PDO $pdo): bool
{
    try {
        $n = (int) $pdo->query("SELECT COUNT(*) FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'aq_alertas_politica'")->fetchColumn();

        return $n > 0;
    } catch (Throwable $e) {
        return false;
    }
}

function aquaiot_deploy_stmt_chunks(string $raw): array
{
    $raw   = preg_replace('/^\s*--[^\n]*$/m', '', $raw) ?? '';
    $parts = preg_split('/;\s*\R/', trim($raw)) ?: [];

    return array_values(array_filter(array_map('trim', $parts)));
}

/** Mesmo conteúdo que deploy/sql/aq-alertas-politica-templates-globais-seed.sql (fallback se o ficheiro não existir no servidor). */
function aquaiot_deploy_seed_templates_globais_sql(): string
{
    return <<<'SQL'
UPDATE aq_alertas_politica SET titulo_template = '🔴 WAN offline | #{codigo} {nome}', corpo_template = 'Tipo: WAN / Internet do local\nTempo offline: {offline_min} min\nSistema: {nome} (#{codigo})' WHERE sistema_codigo = 0 AND tipo = 'wan_offline';
UPDATE aq_alertas_politica SET titulo_template = '❌ Sem API | #{codigo} {nome}', corpo_template = 'Tipo: dados sem retorno (API)\nSem resposta há ~{h} h\nEquipamento / link: verificar\nSistema: {nome} (#{codigo})' WHERE sistema_codigo = 0 AND tipo = 'dados_sem_retorno';
UPDATE aq_alertas_politica SET titulo_template = '⏸️ Dados parados | #{codigo} {nome}', corpo_template = 'Tipo: dados congelados (sensores sem variação)\nTempo: ~{h} h | Sup {txt_sup}% | Inf {txt_inf}%\nSistema: {nome} (#{codigo})' WHERE sistema_codigo = 0 AND tipo = 'dados_congelados';
UPDATE aq_alertas_politica SET titulo_template = '🌊 Transbordo SUP | #{codigo} {nome}', corpo_template = 'Tipo: transbordo reservatório superior\nEA1={ea1} (máx. calib. {ea_max_sup}){pct_txt}\nSistema: {nome} (#{codigo})' WHERE sistema_codigo = 0 AND tipo = 'sup_transbordo';
UPDATE aq_alertas_politica SET titulo_template = '🌊 Transbordo INF | #{codigo} {nome}', corpo_template = 'Tipo: transbordo reservatório inferior\nEA2={ea2} (máx. calib. {ea_max_inf}){pct_txt}\nSistema: {nome} (#{codigo})' WHERE sistema_codigo = 0 AND tipo = 'inf_transbordo';
UPDATE aq_alertas_politica SET titulo_template = '📈 Ultrapassagem SUP | #{codigo} {nome}', corpo_template = 'Tipo: nível superior > 100%\nLeitura: {sup}%\nSistema: {nome} (#{codigo})' WHERE sistema_codigo = 0 AND tipo = 'sup_ultrapassagem';
UPDATE aq_alertas_politica SET titulo_template = '🚨 Nível CRÍTICO SUP | #{codigo} {nome}', corpo_template = 'Tipo: reservatório superior crítico\nNível: {sup}% (≤ {sup_crit}%)\nSistema: {nome} (#{codigo})' WHERE sistema_codigo = 0 AND tipo = 'sup_critico';
UPDATE aq_alertas_politica SET titulo_template = '⚠️ Aviso mínimo SUP | #{codigo} {nome}', corpo_template = 'Tipo: reservatório superior abaixo do aviso\nNível: {sup}% (aviso {sup_warn}%)\nSistema: {nome} (#{codigo})' WHERE sistema_codigo = 0 AND tipo = 'sup_aviso';
UPDATE aq_alertas_politica SET titulo_template = '📈 Ultrapassagem INF | #{codigo} {nome}', corpo_template = 'Tipo: nível inferior > 100%\nLeitura: {inf}%\nSistema: {nome} (#{codigo})' WHERE sistema_codigo = 0 AND tipo = 'inf_ultrapassagem';
UPDATE aq_alertas_politica SET titulo_template = '🚨 Nível CRÍTICO INF | #{codigo} {nome}', corpo_template = 'Tipo: reservatório inferior crítico\nNível: {inf}% (≤ {inf_crit}%)\nSistema: {nome} (#{codigo})' WHERE sistema_codigo = 0 AND tipo = 'inf_critico';
UPDATE aq_alertas_politica SET titulo_template = '⚠️ Aviso mínimo INF | #{codigo} {nome}', corpo_template = 'Tipo: reservatório inferior abaixo do aviso\nNível: {inf}% (aviso {inf_warn}%)\nSistema: {nome} (#{codigo})' WHERE sistema_codigo = 0 AND tipo = 'inf_aviso';
UPDATE aq_alertas_politica SET titulo_template = '🌙 Vazamento noturno | #{codigo} {nome}', corpo_template = 'Tipo: consumo noturno elevado\nVazão: {vazao_lh} L/h (limite {limite_lh} L/h)\nSistema: {nome} (#{codigo})' WHERE sistema_codigo = 0 AND tipo = 'vazamento_noturno';
UPDATE aq_alertas_politica SET titulo_template = '📊 Consumo anômalo (dia) | #{codigo} {nome}', corpo_template = 'Tipo: consumo diário acima do normal\nHoje: {consumo_hoje} m³ ({fator}x vs média {media_diaria} m³/dia)\nSistema: {nome} (#{codigo})' WHERE sistema_codigo = 0 AND tipo = 'consumo_anomalo_diario';
UPDATE aq_alertas_politica SET titulo_template = '⚡ Surto elétrico | #{codigo} {nome}', corpo_template = 'Tipo: surto elétrico ({bomba_nome})\nDesligar e verificar proteções.\nSistema: {nome} (#{codigo})' WHERE sistema_codigo = 0 AND tipo = 'bomba0_surto';
UPDATE aq_alertas_politica SET titulo_template = '⚡ Surto elétrico | #{codigo} {nome}', corpo_template = 'Tipo: surto elétrico ({bomba_nome})\nDesligar e verificar proteções.\nSistema: {nome} (#{codigo})' WHERE sistema_codigo = 0 AND tipo = 'bomba1_surto';
UPDATE aq_alertas_politica SET titulo_template = '⚡ Surto elétrico | #{codigo} {nome}', corpo_template = 'Tipo: surto elétrico ({bomba_nome})\nDesligar e verificar proteções.\nSistema: {nome} (#{codigo})' WHERE sistema_codigo = 0 AND tipo = 'bomba2_surto';
UPDATE aq_alertas_politica SET titulo_template = '🔧 Falha de bomba | #{codigo} {nome}', corpo_template = 'Tipo: falha elétrica ({bomba_nome})\nVerificar painel / contactores.\nSistema: {nome} (#{codigo})' WHERE sistema_codigo = 0 AND tipo = 'bomba0_falha';
UPDATE aq_alertas_politica SET titulo_template = '🔧 Falha de bomba | #{codigo} {nome}', corpo_template = 'Tipo: falha elétrica ({bomba_nome})\nVerificar painel / contactores.\nSistema: {nome} (#{codigo})' WHERE sistema_codigo = 0 AND tipo = 'bomba1_falha';
UPDATE aq_alertas_politica SET titulo_template = '🔧 Falha de bomba | #{codigo} {nome}', corpo_template = 'Tipo: falha elétrica ({bomba_nome})\nVerificar painel / contactores.\nSistema: {nome} (#{codigo})' WHERE sistema_codigo = 0 AND tipo = 'bomba2_falha';
SQL;
}

function aquaiot_deploy_exec_safe(PDO $pdo, string $sql, string $label): void
{
    try {
        $pdo->exec($sql);
        fwrite(STDOUT, "  OK: {$label}\n");
    } catch (PDOException $e) {
        $code = (string) $e->getCode();
        $msg  = $e->getMessage();
        if (str_contains($msg, '1060') || str_contains($msg, 'Duplicate column')) {
            fwrite(STDOUT, "  Ignorado (coluna já existe): {$label}\n");

            return;
        }
        if (str_contains($msg, '1050') || str_contains($msg, 'already exists')) {
            fwrite(STDOUT, "  Ignorado (já existe): {$label}\n");

            return;
        }
        fwrite(STDERR, "  ERRO {$label}: {$msg}\n");
        throw $e;
    }
}

// ── Base: tabelas + linhas globais (se ainda não existirem) ─────────────────
if (!aquaiot_deploy_tem_tabela_politica($pdo)) {
    $basePath = __DIR__ . '/sql/aq-alertas-modelo-completo.sql';
    if (!is_readable($basePath)) {
        fwrite(STDERR, "Tabela aq_alertas_politica inexistente. SQL em falta: {$basePath}\n");
        exit(1);
    }
    fwrite(STDOUT, "Tabela aq_alertas_politica inexistente — a executar aq-alertas-modelo-completo.sql…\n");
    $rawBase = file_get_contents($basePath) ?: '';
    foreach (aquaiot_deploy_stmt_chunks($rawBase) as $i => $stmt) {
        aquaiot_deploy_exec_safe($pdo, $stmt . ';', 'modelo-completo #' . ($i + 1));
    }
}

// ── Colunas de templates ───────────────────────────────────────────────────
$schemaPath = __DIR__ . '/sql/aq-alertas-politica-mensagens.sql';
if (!is_readable($schemaPath)) {
    fwrite(STDERR, "SQL em falta: {$schemaPath}\n");
    exit(1);
}
fwrite(STDOUT, "A aplicar alterações de schema…\n");
$raw = file_get_contents($schemaPath) ?: '';
foreach (aquaiot_deploy_stmt_chunks($raw) as $i => $stmt) {
    aquaiot_deploy_exec_safe($pdo, $stmt . ';', 'schema #' . ($i + 1));
}

// ── Seed templates globais ───────────────────────────────────────────────────
if ($noSeed) {
    fwrite(STDOUT, "Concluído (--no-seed: sem UPDATE dos templates globais).\n");
    exit(0);
}

$seedPath = __DIR__ . '/sql/aq-alertas-politica-templates-globais-seed.sql';
$rawSeed  = is_readable($seedPath) ? (string) file_get_contents($seedPath) : '';
if ($rawSeed === '') {
    fwrite(STDOUT, "Aviso: seed SQL não encontrado em {$seedPath} — a usar SQL embutido no script.\n");
    $rawSeed = aquaiot_deploy_seed_templates_globais_sql();
}
fwrite(STDOUT, "A preencher templates globais (sistema_codigo=0)…\n");
$n       = 0;
foreach (aquaiot_deploy_stmt_chunks($rawSeed) as $stmt) {
    $pdo->exec($stmt . ';');
    $n++;
}
fwrite(STDOUT, "OK: {$n} UPDATEs de templates globais.\n");
fwrite(STDOUT, "Nota: sistemas com override em aq_alertas_politica continuam a usar a linha desse sistema;\n");
fwrite(STDOUT, "      'Herdar global' no admin volta a estes textos + cooldowns do modelo 0.\n");
