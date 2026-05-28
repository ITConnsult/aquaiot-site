#!/usr/bin/env bash
# Instala rotação de logs AquaIOT (requer sudo). Ver deploy/concluido/LOGS-ROTACAO.md
set -euo pipefail
REPO_ROOT="$(cd "$(dirname "$0")/../.." && pwd)"
CONF_SRC="${REPO_ROOT}/deploy/logrotate.d/aquaiot-v2.conf"
if [[ ! -f "$CONF_SRC" ]]; then
  echo "Não encontrado: $CONF_SRC" >&2
  exit 1
fi
sudo install -m 0644 "$CONF_SRC" /etc/logrotate.d/aquaiot-v2
echo "Instalado: /etc/logrotate.d/aquaiot-v2"
sudo logrotate -d /etc/logrotate.d/aquaiot-v2
echo "Dry-run concluído. Rotação imediata: sudo logrotate -f /etc/logrotate.d/aquaiot-v2"
