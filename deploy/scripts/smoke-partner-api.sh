#!/usr/bin/env bash
# Smoke API Parceiros v1 (homolog)
# Uso:
#   export AQ_PARTNER_KEY='aq_live_...'
#   export AQ_PARTNER_BASE='https://hmlg.aquaiot.com.br/aquaiot-v2/api/v1'
#   export AQ_PARTNER_SISTEMA=431   # opcional
#   bash deploy/scripts/smoke-partner-api.sh
set -euo pipefail

BASE="${AQ_PARTNER_BASE:-https://hmlg.aquaiot.com.br/aquaiot-v2/api/v1}"
KEY="${AQ_PARTNER_KEY:-}"
SYS="${AQ_PARTNER_SISTEMA:-}"

if [[ -z "$KEY" && -f /tmp/aq_partner_smoke_key.txt ]]; then
  KEY=$(cat /tmp/aq_partner_smoke_key.txt)
fi
if [[ -z "$KEY" ]]; then
  echo "Defina AQ_PARTNER_KEY" >&2
  exit 1
fi

api() {
  local route="$1"
  curl -sS -o /tmp/aq_partner_resp.json -w "%{http_code}" \
    -H "Authorization: Bearer ${KEY}" \
    -H "Accept: application/json" \
    "${BASE}/index.php?route=${route}"
}

echo "== Partner API smoke =="
echo "BASE=$BASE"

code=$(api "/me")
echo "GET /me → HTTP $code"
[[ "$code" == "200" ]] || { cat /tmp/aq_partner_resp.json; exit 1; }

code=$(api "/systems")
echo "GET /systems → HTTP $code"
[[ "$code" == "200" ]] || { cat /tmp/aq_partner_resp.json; exit 1; }

if [[ -z "$SYS" ]]; then
  SYS=$(php -r '$j=json_decode(file_get_contents("/tmp/aq_partner_resp.json"),true); echo $j["systems"][0]["codigo"]??"";' 2>/dev/null || true)
fi

if [[ -n "$SYS" ]]; then
  for sub in status nivel alertas autonomia config; do
    code=$(api "/systems/${SYS}/${sub}")
    echo "GET /systems/${SYS}/${sub} → HTTP $code"
    [[ "$code" == "200" || "$code" == "502" || "$code" == "403" || "$code" == "404" ]] || { cat /tmp/aq_partner_resp.json; exit 1; }
  done
  code=$(api "/systems/999999/status")
  echo "GET forbidden system → HTTP $code (expect 403)"
  [[ "$code" == "403" ]] || { cat /tmp/aq_partner_resp.json; exit 1; }
fi

code=$(curl -sS -o /tmp/aq_partner_resp.json -w "%{http_code}" "${BASE}/index.php?route=/me")
echo "GET /me sem key → HTTP $code (expect 401)"
[[ "$code" == "401" ]] || exit 1

# F2 — webhooks (requer acção webhooks_manage no perfil)
code=$(api "/webhooks")
echo "GET /webhooks → HTTP $code"
[[ "$code" == "200" || "$code" == "403" ]] || { cat /tmp/aq_partner_resp.json; exit 1; }

echo "OK — smoke partner API passou."
