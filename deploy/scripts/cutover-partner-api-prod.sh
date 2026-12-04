#!/usr/bin/env bash
# Cutover API Parceiros F1–F3: homolog → produção
# Uso: bash deploy/scripts/cutover-partner-api-prod.sh
set -euo pipefail

HMLG=/home/itconn13/web/hmlg.aquaiot.com.br/public_html/public/aquaiot-v2
PRD=/home/itconn13/web/aquaiot.com.br/public_html/aquaiot-v2
DEPLOY=/home/itconn13/web/aquaiot.com.br/deploy
STAMP=$(date +%Y%m%d-%H%M%S)
BACKUP_DIR=/home/itconn13/web/aquaiot.com.br/private/backups
mkdir -p "$BACKUP_DIR"

echo "== Cutover Partner API → produção ($STAMP) =="
echo "HMLG=$HMLG"
echo "PRD=$PRD"

# ── 1) Backup schema/tabelas relevantes (se existirem) + dump leve ───────────
echo "-- Backup DB (estrutura aquaiot) --"
php -r '
require "'"$PRD"'/config.php";
$out = "'"$BACKUP_DIR"'/pre-partner-'"$STAMP"'.sql";
$host = DB_HOST; $db = DB_NAME; $user = DB_USER; $pass = DB_PASS;
$cmd = sprintf(
  "mysqldump --single-transaction --no-tablespaces -h%s -u%s -p%s %s --ignore-table=%s.mcx_leituras --ignore-table=%s.aq_parceiro_api_log 2>/dev/null | head -c 5 >/dev/null; echo ok",
  escapeshellarg($host), escapeshellarg($user), escapeshellarg($pass), escapeshellarg($db), escapeshellarg($db), escapeshellarg($db)
);
# Dump só das tabelas que vamos tocar + metadata
$tables = "aq_condominio_sistemas aq_alertas aq_clientes";
$full = sprintf(
  "mysqldump --single-transaction --no-tablespaces -h%s -u%s -p%s %s %s > %s",
  escapeshellarg($host), escapeshellarg($user), escapeshellarg($pass), escapeshellarg($db), $tables, escapeshellarg($out)
);
passthru($full, $code);
echo "backup_exit=$code file=$out size=".(@filesize($out)?:0)."\n";
exit($code === 0 ? 0 : 1);
'

# ── 2) Copiar lib Partner cedo (para ensureSchema) ───────────────────────────
echo "-- Pré-cópia lib/Partner + api/v1 --"
mkdir -p "$PRD/lib/Partner" "$PRD/api/v1" "$PRD/docs"
rsync -a "$HMLG/lib/Partner/" "$PRD/lib/Partner/"
rsync -a "$HMLG/api/v1/" "$PRD/api/v1/"

# ── 3) SQL migração ──────────────────────────────────────────────────────────
echo "-- SQL api-parceiros-completo + F2 --"
php <<'PHP'
<?php
require '/home/itconn13/web/aquaiot.com.br/public_html/aquaiot-v2/config.php';

$files = [
  '/home/itconn13/web/aquaiot.com.br/deploy/sql/api-parceiros-completo.sql',
  '/home/itconn13/web/aquaiot.com.br/deploy/sql/api-parceiros-f2-webhooks.sql',
];
$pdo = db();
foreach ($files as $file) {
  if (!is_file($file)) { echo "MISSING $file\n"; continue; }
  $sql = file_get_contents($file);
  // strip comments lines for simple split
  $sql = preg_replace('/^--.*$/m', '', $sql);
  foreach (preg_split('/;\s*\n/', $sql) as $stmt) {
    $stmt = trim($stmt);
    if ($stmt === '' || stripos($stmt, 'SET FOREIGN_KEY') === 0 && strlen($stmt) < 40) {
      // still run SET
    }
    if ($stmt === '') continue;
    // skip purge examples
    if (stripos($stmt, 'DELETE FROM aq_parceiro') === 0) continue;
    try {
      $pdo->exec($stmt);
      echo 'OK '.substr(preg_replace('/\s+/', ' ', $stmt), 0, 70)."\n";
    } catch (Throwable $e) {
      // IF NOT EXISTS / IGNORE noise
      if (str_contains($e->getMessage(), 'already exists') || str_contains($e->getMessage(), 'Duplicate')) {
        echo 'SKIP '.$e->getMessage()."\n";
      } else {
        echo 'ERR '.$e->getMessage()."\nSTMT ".substr($stmt,0,100)."\n";
      }
    }
  }
}
// ensure signing_secret via raw alter if PartnerWebhook not loaded yet
try {
  $n = (int)$pdo->query("SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='aq_parceiro_webhooks' AND COLUMN_NAME='signing_secret'")->fetchColumn();
  if ($n < 1) {
    $pdo->exec("ALTER TABLE aq_parceiro_webhooks ADD COLUMN signing_secret VARCHAR(128) NULL AFTER secret_hash");
    echo "OK ALTER signing_secret\n";
  } else {
    echo "OK signing_secret exists\n";
  }
} catch (Throwable $e) { echo "WARN schema ".$e->getMessage()."\n"; }
$pdo->exec("INSERT IGNORE INTO aq_parceiro_perfil_acoes (perfil_id, acao) VALUES
  (2,'webhooks_manage'),(2,'sistema_config'),
  (3,'webhooks_manage'),(3,'sistema_config'),(3,'sistema_config_patch'),(3,'io_config_get')");
echo "tables=". $pdo->query("SHOW TABLES LIKE 'aq_parceiro%'")->rowCount() ."\n";
PHP

# ── 4) Copiar restante do código ─────────────────────────────────────────────
echo "-- Rsync restantes Partner --"
cp -f "$HMLG/api/actions/admin_parceiros.php" "$PRD/api/actions/"
cp -f "$HMLG/api/actions/parceiro_portal.php" "$PRD/api/actions/"
cp -f "$HMLG/api/action_groups/40-parceiros.php" "$PRD/api/action_groups/"
cp -f "$HMLG/api/action_groups/45-parceiro-portal.php" "$PRD/api/action_groups/"
mkdir -p "$PRD/includes/admin_tabs"
cp -f "$HMLG/includes/admin_tabs/tab_parceiros.php" "$PRD/includes/admin_tabs/"
cp -f "$HMLG/assets/js/admin-parceiros.js" "$PRD/assets/js/"
cp -f "$HMLG/portal-parceiro.php" "$PRD/"
cp -f "$HMLG/docs/api-v1-curl.md" "$PRD/docs/"
cp -f "$HMLG/docs/api-v1-openapi.yaml" "$PRD/docs/"

echo "-- Patches ficheiros existentes --"
php <<'PHP'
<?php
$PRD = '/home/itconn13/web/aquaiot.com.br/public_html/aquaiot-v2';

// api/index.php
$f = "$PRD/api/index.php";
$c = file_get_contents($f);
$c = str_replace(
  "\$_csrf_public = ['login', 'esqueci_senha', 'redefinir_senha', 'orc_aprovacao_get', 'orc_aprovacao_confirmar', 'prop_aprovacao_get', 'prop_aprovar', 'prop_registrar_pdf', 'wa_zapi_webhook', 'ig_oauth_callback'];",
  "\$_csrf_public = ['login', 'esqueci_senha', 'redefinir_senha', 'orc_aprovacao_get', 'orc_aprovacao_confirmar', 'prop_aprovacao_get', 'prop_aprovar', 'prop_registrar_pdf', 'wa_zapi_webhook', 'ig_oauth_callback', 'parceiro_portal_login', 'parceiro_portal_logout'];",
  $c,
  $n1
);
if (!str_contains($c, "'admin_parceiros'")) {
  $c = str_replace(
    "    'admin_seguranca', 'admin_auditoria', 'manutencoes', 'financeiro',\n];",
    "    'admin_seguranca', 'admin_auditoria', 'manutencoes', 'financeiro',\n    'admin_parceiros',\n];",
    $c,
    $n2
  );
} else { $n2 = 0; }
file_put_contents($f, $c);
echo "api/index.php csrf=$n1 admin_only=$n2\n";

// cron_alertas.php
$f = "$PRD/cron_alertas.php";
$c = file_get_contents($f);
$old = <<<'OLD'
function registrarAlerta(PDO $pdo, int $sistemaCodigo, string $tipo, float $valor, int $notificados): void {
    $pdo->prepare("
        INSERT INTO aq_alertas_disparados (sistema_codigo, tipo, valor, notificados)
        VALUES (?,?,?,?)
    ")->execute([$sistemaCodigo, $tipo, $valor, $notificados]);
}
OLD;
$new = <<<'NEW'
function registrarAlerta(PDO $pdo, int $sistemaCodigo, string $tipo, float $valor, int $notificados): void {
    $pdo->prepare("
        INSERT INTO aq_alertas_disparados (sistema_codigo, tipo, valor, notificados)
        VALUES (?,?,?,?)
    ")->execute([$sistemaCodigo, $tipo, $valor, $notificados]);
    if (class_exists('PartnerWebhook', false) || is_file(__DIR__ . '/lib/Partner/PartnerWebhook.php')) {
        require_once __DIR__ . '/lib/Partner/PartnerWebhook.php';
        PartnerWebhook::onAlertaDisparado($sistemaCodigo, $tipo, $valor, $notificados);
    }
}
NEW;
if (!str_contains($c, 'PartnerWebhook::onAlertaDisparado')) {
  if (!str_contains($c, $old)) { echo "WARN cron registrarAlerta pattern mismatch\n"; }
  else { $c = str_replace($old, $new, $c); echo "OK cron registrarAlerta\n"; }
} else { echo "OK cron already hooked\n"; }
$old2 = <<<'OLD'
$elapsed = round((microtime(true) - CRON_START) * 1000);
$log("Concluído. {$totalAlertas} alerta(s) disparado(s). ({$elapsed}ms)");
aquaiot_ops_heartbeat('cron_alertas', ['alertas' => $totalAlertas, 'ms' => (int) $elapsed]);
OLD;
$new2 = <<<'NEW'
$elapsed = round((microtime(true) - CRON_START) * 1000);
$log("Concluído. {$totalAlertas} alerta(s) disparado(s). ({$elapsed}ms)");
if (is_file(__DIR__ . '/lib/Partner/PartnerWebhook.php')) {
    require_once __DIR__ . '/lib/Partner/PartnerWebhook.php';
    $retries = PartnerWebhook::processRetries(40);
    if ($retries > 0) {
        $log("Partner webhooks: {$retries} retry(s) processado(s).");
    }
}
aquaiot_ops_heartbeat('cron_alertas', ['alertas' => $totalAlertas, 'ms' => (int) $elapsed]);
NEW;
if (!str_contains($c, 'PartnerWebhook::processRetries')) {
  if (str_contains($c, $old2)) { $c = str_replace($old2, $new2, $c); echo "OK cron retries\n"; }
  else { echo "WARN cron retries pattern mismatch\n"; }
}
file_put_contents($f, $c);

// coletor_rede.php
$f = "$PRD/coletor_rede.php";
$c = file_get_contents($f);
$needle = <<<'N'
        ')->execute([$codigo, 'wan_offline', (float) $offlineMin, (int) ($res['enviados'] ?? 0)]);
        if (aquaiot_alertas_politica_push($polMap, 'wan_offline')) {
N;
$repl = <<<'N'
        ')->execute([$codigo, 'wan_offline', (float) $offlineMin, (int) ($res['enviados'] ?? 0)]);
        if (is_file(__DIR__ . '/lib/Partner/PartnerWebhook.php')) {
            require_once __DIR__ . '/lib/Partner/PartnerWebhook.php';
            PartnerWebhook::onAlertaDisparado($codigo, 'wan_offline', (float) $offlineMin, (int) ($res['enviados'] ?? 0));
        }
        if (aquaiot_alertas_politica_push($polMap, 'wan_offline')) {
N;
if (!str_contains($c, "PartnerWebhook::onAlertaDisparado(\$codigo, 'wan_offline'")) {
  if (str_contains($c, $needle)) { $c = str_replace($needle, $repl, $c); echo "OK coletor_rede\n"; }
  else { echo "WARN coletor_rede pattern mismatch\n"; }
  file_put_contents($f, $c);
} else { echo "OK coletor already hooked\n"; }

echo "patches done\n";
PHP

# UI wiring (same patches as homolog)
python3 - <<'PY'
from pathlib import Path
PRD = Path('/home/itconn13/web/aquaiot.com.br/public_html/aquaiot-v2')

# sidebar
p = PRD/'includes/admin_sidebar_topbar.php'
t = p.read_text()
if "data-tab=\"parceiros\"" not in t:
    needle = '''    <button class="sb-item" data-tab="blog" data-tip="Blog Landing" onclick="switchTab('blog')">
      <svg class="sb-icon" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 2.5h10a1 1 0 011 1v9a1 1 0 01-1 1H3a1 1 0 01-1-1v-9a1 1 0 011-1z"/><path d="M5 5h6M5 7.5h4M5 10h5"/></svg>
      <span class="sb-label">Blog</span>
    </button>

    <div class="sb-section">Monitron</div>'''
    insert = '''    <button class="sb-item" data-tab="blog" data-tip="Blog Landing" onclick="switchTab('blog')">
      <svg class="sb-icon" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 2.5h10a1 1 0 011 1v9a1 1 0 01-1 1H3a1 1 0 01-1-1v-9a1 1 0 011-1z"/><path d="M5 5h6M5 7.5h4M5 10h5"/></svg>
      <span class="sb-label">Blog</span>
    </button>
    <button class="sb-item" data-tab="parceiros" data-tip="API Parceiros" onclick="switchTab('parceiros')">
      <svg class="sb-icon" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M2 5h5v6H2zM9 5h5v6H9z"/><path d="M4.5 3.5v1.5M11.5 3.5v1.5M4.5 11v1.5M11.5 11v1.5"/></svg>
      <span class="sb-label">API Parceiros</span>
    </button>

    <div class="sb-section">Monitron</div>'''
    if needle not in t:
        raise SystemExit('sidebar needle missing')
    p.write_text(t.replace(needle, insert, 1))
    print('OK sidebar')
else:
    print('OK sidebar already')

# content tabs
p = PRD/'includes/admin_content_tabs.php'
t = p.read_text()
if 'tab_parceiros.php' not in t:
    t = t.replace("<?php require $tabDir . '/tab_blog.php'; ?>\n\n  </div><!-- /content -->",
                  "<?php require $tabDir . '/tab_blog.php'; ?>\n<?php require $tabDir . '/tab_parceiros.php'; ?>\n\n  </div><!-- /content -->")
    p.write_text(t)
    print('OK content_tabs')
else:
    print('OK content_tabs already')

# admin.php script
p = PRD/'admin.php'
t = p.read_text()
if 'admin-parceiros.js' not in t:
    t = t.replace('<script src="assets/js/admin-blog.js?v=<?= AQV2_ADMIN_ASSETS_VER ?>"></script>',
                  '<script src="assets/js/admin-blog.js?v=<?= AQV2_ADMIN_ASSETS_VER ?>"></script>\n<script src="assets/js/admin-parceiros.js?v=<?= AQV2_ADMIN_ASSETS_VER ?>"></script>')
    p.write_text(t)
    print('OK admin.php')
else:
    print('OK admin.php already')

# admin-main.js
p = PRD/'assets/js/admin-main.js'
t = p.read_text()
t2 = t.replace("blog:'Blog Landing',financeiro:", "blog:'Blog Landing',parceiros:'API Parceiros',financeiro:")
if "parceiros:'API Parceiros'" not in t2:
    raise SystemExit('TAB_LABELS patch failed')
if "n === 'parceiros'" not in t2:
    t2 = t2.replace(
        "  if (n === 'blog' && typeof blogInit === 'function') {\n    blogInit();\n  }\n}",
        "  if (n === 'blog' && typeof blogInit === 'function') {\n    blogInit();\n  }\n  if (n === 'parceiros' && typeof parceiroInit === 'function') {\n    parceiroInit();\n  }\n}"
    )
p.write_text(t2)
print('OK admin-main.js')

# asset version
p = PRD/'includes/asset_version.php'
t = p.read_text()
import re
t = re.sub(r"define\('AQV2_ADMIN_ASSETS_VER', '[^']+'\);", "define('AQV2_ADMIN_ASSETS_VER', '88');", t)
p.write_text(t)
print('OK asset_version 88')

# admin-panel.css append if missing
p = PRD/'assets/css/admin-panel.css'
t = p.read_text()
if '#tab-parceiros .card' not in t:
    t += '''

/* API Parceiros — painéis opacos (fundo busy) */
#tab-parceiros .card{
  background:rgba(10,22,38,.96);
  backdrop-filter:blur(14px);
  -webkit-backdrop-filter:blur(14px);
  border:1px solid var(--rim);
  border-radius:12px;
  box-shadow:0 8px 28px rgba(0,0,0,.45);
}
#tab-parceiros .form-control,
#tab-parceiros select.form-control,
#tab-parceiros textarea.form-control{
  width:100%;
  background:rgba(6,14,26,.92);
  border:1px solid var(--rim);
  border-radius:7px;
  padding:.5rem .7rem;
  color:var(--txt);
  font-family:inherit;
  font-size:.82rem;
  outline:none;
  color-scheme:dark;
}
#tab-parceiros .form-control:focus,
#tab-parceiros select.form-control:focus,
#tab-parceiros textarea.form-control:focus{border-color:rgba(0,180,255,.55)}
#tab-parceiros select.form-control option{background:#0f2138;color:#e6f0ff}
#tab-parceiros .parceiro-row{
  display:block;width:100%;text-align:left;
  padding:.55rem .65rem;
  background:rgba(6,14,26,.88);
  border:1px solid var(--rim);
  border-radius:8px;
  cursor:pointer;color:inherit;font:inherit;
  transition:border-color .15s,background .15s;
}
#tab-parceiros .parceiro-row:hover,
#tab-parceiros .parceiro-row.is-active{
  border-color:rgba(0,180,255,.4);
  background:rgba(0,180,255,.1);
}
#tab-parceiros #parceiroKeyNova{background:rgba(0,40,28,.92)!important}
#tab-parceiros #parceiroSysLista,
#tab-parceiros #parceiroKeyLista,
#tab-parceiros #parceiroLogLista{
  background:rgba(6,14,26,.55);
  border:1px solid rgba(26,58,92,.55);
  border-radius:8px;
  padding:.45rem .55rem;
}
'''
    p.write_text(t)
    print('OK admin-panel.css')
else:
    print('OK admin-panel.css already')
PY

# ── 4) .env PARTNER_* ────────────────────────────────────────────────────────
echo "-- .env PARTNER --"
php <<'PHP'
<?php
$env = '/home/itconn13/web/aquaiot.com.br/public_html/aquaiot-v2/.env';
// also check private .env locations
$candidates = [
  $env,
  '/home/itconn13/web/aquaiot.com.br/private/.env',
  '/home/itconn13/web/aquaiot.com.br/public_html/private/.env',
];
$target = null;
foreach ($candidates as $c) {
  if (is_file($c) && is_writable($c)) { $target = $c; break; }
}
if (!$target) {
  // discover via config load
  require '/home/itconn13/web/aquaiot.com.br/public_html/aquaiot-v2/config.php';
  echo "WARN: não encontrei .env escrevível; PARTNER_* via getenv actual: "
    . (getenv('PARTNER_API_ENABLED') ?: 'unset') . "\n";
  exit(0);
}
$c = file_get_contents($target);
$add = '';
foreach ([
  'PARTNER_API_ENABLED' => '1',
  'PARTNER_SANDBOX_ENABLED' => '1',
  'PARTNER_DEFAULT_RATE_RPM' => '120',
] as $k => $v) {
  if (!preg_match('/^'.preg_quote($k,'/').'=/m', $c)) {
    $add .= "$k=$v\n";
  }
}
if ($add !== '') {
  if ($c !== '' && !str_ends_with($c, "\n")) $c .= "\n";
  $c .= "\n# API Parceiros (cutover ".date('Y-m-d').")\n".$add;
  file_put_contents($target, $c);
  echo "OK appended PARTNER_* to $target\n";
} else {
  echo "OK PARTNER_* already in $target\n";
}
PHP

# ── 5) Seed parceiro piloto (sem vincular equipamento automático) ────────────
echo "-- Seed piloto produção --"
php <<'PHP'
<?php
require '/home/itconn13/web/aquaiot.com.br/public_html/aquaiot-v2/config.php';
require_once '/home/itconn13/web/aquaiot.com.br/public_html/aquaiot-v2/lib/Partner/PartnerAuth.php';
require_once '/home/itconn13/web/aquaiot.com.br/public_html/aquaiot-v2/lib/Partner/PartnerPortalAuth.php';
require_once '/home/itconn13/web/aquaiot.com.br/public_html/aquaiot-v2/lib/Partner/PartnerWebhook.php';
PartnerWebhook::ensureSchema();

$pdo = db();
$st = $pdo->prepare("SELECT id FROM aq_parceiros WHERE slug='piloto' LIMIT 1");
$st->execute();
$pid = (int)$st->fetchColumn();
if ($pid <= 0) {
  $pdo->prepare("INSERT INTO aq_parceiros (slug,nome,email_contato,ambiente,perfil_id,rate_limit_rpm,ativo,observacoes)
    VALUES ('piloto','Parceiro Piloto','piloto@aquaiot.com.br','live',3,120,1,'Cutover F1-F3 produção')")->execute();
  $pid = (int)$pdo->lastInsertId();
  echo "parceiro created id=$pid\n";
} else {
  echo "parceiro exists id=$pid\n";
}

// portal user
$email = 'portal.piloto@aquaiot.com.br';
$pass = 'ParceiroProd!' . bin2hex(random_bytes(3));
$st = $pdo->prepare('SELECT id FROM aq_parceiro_usuarios WHERE email=?');
$st->execute([$email]);
$uid = (int)$st->fetchColumn();
$hash = PartnerPortalAuth::hashPassword($pass);
if ($uid) {
  $pdo->prepare('UPDATE aq_parceiro_usuarios SET senha_hash=?, ativo=1, parceiro_id=?, nome=? WHERE id=?')
    ->execute([$hash, $pid, 'Portal Piloto', $uid]);
} else {
  $pdo->prepare('INSERT INTO aq_parceiro_usuarios (parceiro_id,nome,email,senha_hash,ativo) VALUES (?,?,?,?,1)')
    ->execute([$pid, 'Portal Piloto', $email, $hash]);
}
file_put_contents('/tmp/aq_partner_prod_portal_creds.txt', "email=$email\npassword=$pass\nportal=https://aquaiot.com.br/aquaiot-v2/portal-parceiro.php\n");

// live key
$g = PartnerAuth::generateKey('live');
$pdo->prepare('INSERT INTO aq_parceiro_api_keys (parceiro_id,nome,key_prefix,key_hash,ambiente,rate_limit_rpm) VALUES (?,?,?,?,?,120)')
  ->execute([$pid, 'Produção cutover', $g['prefix'], $g['hash'], 'live']);
file_put_contents('/tmp/aq_partner_prod_key.txt', $g['plain']);
echo "key_prefix={$g['prefix']}\n";
echo "creds /tmp/aq_partner_prod_portal_creds.txt\n";
echo "key /tmp/aq_partner_prod_key.txt\n";

// CORS site itself
$pdo->prepare("INSERT INTO aq_parceiro_origens_cors (parceiro_id,origem,ativo) VALUES (?,'https://aquaiot.com.br',1)
  ON DUPLICATE KEY UPDATE ativo=1")->execute([$pid]);
echo "OK seed\n";
PHP

echo "== Cutover código/DB concluído =="
echo "PRÓXIMO (manual Hestia prod):"
echo "  location /aquaiot-v2/api/v1/ { try_files \$uri \$uri/ /aquaiot-v2/api/v1/index.php?route=\$uri&\$args; }"
echo "  fastcgi socket prod: unix:/run/php/php8.4-fpm-aquaiot.com.br.sock"
echo "Depois smoke:"
echo "  export AQ_PARTNER_KEY=\$(cat /tmp/aq_partner_prod_key.txt)"
echo "  export AQ_PARTNER_BASE=https://aquaiot.com.br/aquaiot-v2/api/v1"
echo "  bash deploy/scripts/smoke-partner-api.sh"
