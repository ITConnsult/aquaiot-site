#!/usr/bin/env bash
# Smoke pós-deploy (E1.1) — health + opcional contrato API (login, me, CSRF, cliente, admin).
# Requer: php com extensão curl, acesso HTTP ao ambiente alvo.
#
# Exemplo só health:
#   export AQ_SMOKE_BASE_URL="https://hmlg.aquaiot.com.br/public/aquaiot-v2"
#   bash deploy/scripts/smoke-api.sh
# Produção com HEALTHCHECK_SECRET: opcional export AQ_SMOKE_HEALTHCHECK_SECRET="…" (ver tests/ApiContractSmoke.php)
#
# Exemplo completo (alinhado a CHECKLIST 0.3):
#   export AQ_SMOKE_EMAIL="..." AQ_SMOKE_PASSWORD="..." AQ_SMOKE_SISTEMA="123"
#   export AQ_SMOKE_ADMIN_EMAIL="..." AQ_SMOKE_ADMIN_PASSWORD="..."
#   bash deploy/scripts/smoke-api.sh
set -euo pipefail
ROOT="$(cd "$(dirname "$0")/../.." && pwd)"
exec php "$ROOT/public_html/public/aquaiot-v2/tests/ApiContractSmoke.php"
