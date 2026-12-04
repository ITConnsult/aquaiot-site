#!/usr/bin/env bash
# Smoke QA — abas admin_lte.php (homolog)
set -euo pipefail

ROOT="${AQ_HMLG_V2_ROOT:-/home/itconn13/web/hmlg.aquaiot.com.br/public_html/public/aquaiot-v2}"
SCRIPT="$ROOT/tests/AdminLteTabsSmoke.php"

if [[ ! -f "$SCRIPT" ]]; then
  echo "Não encontrado: $SCRIPT" >&2
  echo "Defina AQ_HMLG_V2_ROOT se o clone homolog estiver noutro caminho." >&2
  exit 1
fi

exec php "$SCRIPT"
