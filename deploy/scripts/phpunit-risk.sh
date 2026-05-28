#!/usr/bin/env bash
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/../.." && pwd)"
PHPUNIT_BIN="$ROOT/public_html/aquaiot-v2/vendor/bin/phpunit"
PHPUNIT_CFG="$ROOT/public_html/aquaiot-v2/phpunit.xml"

if [ ! -x "$PHPUNIT_BIN" ]; then
  if [ "${AQ_REQUIRE_PHPUNIT:-0}" = "1" ] || [ "${GITHUB_ACTIONS:-}" = "true" ]; then
    echo "phpunit não encontrado em $PHPUNIT_BIN"
    echo "Execute: cd public_html/aquaiot-v2 && composer install"
    exit 1
  fi
  echo "phpunit não encontrado — testes unitários ignorados localmente."
  echo "Para habilitar: cd public_html/aquaiot-v2 && composer install"
  exit 0
fi

"$PHPUNIT_BIN" -c "$PHPUNIT_CFG" --testsuite "AquaIOT Unit"
