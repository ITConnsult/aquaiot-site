#!/usr/bin/env bash
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/../.." && pwd)"
cd "$ROOT"

echo "[1/5] PHP syntax check..."
php_files="$(git ls-files '*.php')"
if [ -n "$php_files" ]; then
  while IFS= read -r f; do
    [ -z "$f" ] && continue
    php -l "$f" >/dev/null
  done <<< "$php_files"
fi

echo "[2/5] API action map check..."
php -r '
$map = require "'"$ROOT"'/public_html/aquaiot-v2/api/action_map.php";
if (!is_array($map) || count($map) === 0) {
  fwrite(STDERR, "action_map inválido ou vazio\n");
  exit(1);
}
echo "action_map OK: " . count($map) . " ações\n";
'

echo "[3/5] API smoke (health)..."
if [ -z "${AQ_SMOKE_BASE_URL:-}" ]; then
  if [ "${GITHUB_ACTIONS:-}" = "true" ]; then
    echo "AQ_SMOKE_BASE_URL não definido — configure o segredo AQ_SMOKE_BASE_URL no repositório."
    exit 1
  fi
  echo "AQ_SMOKE_BASE_URL não definido — smoke ignorado (lint + action_map OK). Para rodar smoke:"
  echo "  export AQ_SMOKE_BASE_URL=\"https://…/aquaiot-v2\""
  echo "  bash deploy/scripts/ci-quality-gate.sh"
else
  "$ROOT/deploy/scripts/smoke-api.sh"
fi

echo "[4/5] PHPUnit (base de risco)..."
"$ROOT/deploy/scripts/phpunit-risk.sh"

echo "[5/5] Quality gate concluído com sucesso."
