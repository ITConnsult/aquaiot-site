# Rotação de logs — Fase A1 (`PLANO-ACAO-ARQUITETURA.md`)

Objetivo: evitar crescimento ilimitado de `api/error_log`, logs de cron e do coletor MQTT.

## Ficheiro de configuração

- **Modelo:** `deploy/logrotate.d/aquaiot-v2.conf`
- Contém caminhos **concretos** desta infra (homolog + produção). Se mudarem users ou paths, edita o ficheiro antes de instalar.

## Instalação (Linux com `logrotate`)

No servidor (ou em **cada** servidor onde corre PHP/cron/MQTT):

```bash
# 1) Rever e, se necessário, editar caminhos no ficheiro
sudo nano /caminho/para/hmlg.aquaiot.com.br/deploy/logrotate.d/aquaiot-v2.conf

# 2) Copiar para o sistema
sudo cp /caminho/para/hmlg.aquaiot.com.br/deploy/logrotate.d/aquaiot-v2.conf /etc/logrotate.d/aquaiot-v2
sudo chmod 644 /etc/logrotate.d/aquaiot-v2

# 3) Teste a sintaxe (dry-run)
sudo logrotate -d /etc/logrotate.d/aquaiot-v2

# 4) Forçar uma rotação imediata (opcional, após validar o dry-run)
sudo logrotate -f /etc/logrotate.d/aquaiot-v2
```

### Interpretação do passo 3 (`sudo logrotate -d …`)

Saída **normal e boa** (exemplo real após copiar o conf):

- **`WARNING: … debug mode`** — informativo; em `-d` o logrotate **não altera** ficheiros, só simula.
- **`Reading state from file: /var/lib/logrotate/status`** — com `sudo` deve aparecer **sem** `Permission denied` (confirma que o estado global é lido).
- **`Handling 2 logs`** — corresponde aos **dois blocos** do `aquaiot-v2.conf` (API `error_log` + bloco crons/MQTT).
- **`considering log …` + `log does not need rotating`** — o ficheiro existe, a política (`weekly`, `maxsize`, etc.) e a data no `status` dizem que **ainda não é altura** de rodar; não é erro.
- **`log … does not exist -- skipping`** em `/var/log/aquaiot_*.log` — **esperado** se os crons escrevem só em `…/aquaiot.com.br/logs/`; o `missingok` cobre isso.

**Problema** seria: `error:` com mensagem de sintaxe, ou `error opening … aquaiot-v2` (ficheiro de config ilegível).

### `copytruncate`

Está ativo para não exigir **reload** do PHP-FPM após rodar: o ficheiro mantém-se aberto e o conteúdo é truncado após cópia para `.gz`.

### Pasta `…/aquaiot.com.br/logs/` (produção)

Neste ambiente, **crons e MQTT** escrevem sobretudo em `logs/` ao lado do site (ex.: `aquaiot_alertas.log`, `aquaiot_snmp.log`, `mqtt_collector.log`, `mqtt_collector.err`). O `logrotate` cobre também `/var/log/aquaiot_*.log` para crontabs que ainda usem o caminho dos comentários nos `.php`.

Se a pasta ainda não existir:

```bash
sudo mkdir -p /home/itconn13/web/aquaiot.com.br/logs
sudo chown USOARIO_DA_APP:GRUPO /home/itconn13/web/aquaiot.com.br/logs
```

Substituir `USOARIO_DA_APP` pelo user real (ex.: o do `supervisor` ou `itconn13`).

## Hosting sem `logrotate` (cPanel / painel)

- Usar **“Raw Log Rotation”** / rotação nativa do painel nos mesmos paths, **ou**
- Redirecionar crons para `syslog` (`logger`) e deixar a rotação ao `journald`/serviço do SO.

## A1.3 — Credenciais fora do Git (checklist interno)

Na **raiz** do repo (não inclui `aquaiot-v2/` ignorado):

```bash
cd /home/itconn13/web/hmlg.aquaiot.com.br
git grep -nE 'sk-ant-api[0-9]|BEGIN (RSA |OPENSSH )PRIVATE|DB_PASS=[^$]' -- '*.php' '*.js' '*.json' '*.md' '*.sql' 2>/dev/null || true
```

- Não deve aparecer **chave API real** nem **private key PEM** nem password de BD em ficheiros versionados.
- `.env` real: só em `private/` (fora do Git) com `chmod 600` ou equivalente.

No repositório **`aquaiot-v2/`** (clone separado), repetir o mesmo `git grep` dentro dessa pasta.

## Critério de pronto (A1)

- [x] Ficheiro instalado em `/etc/logrotate.d/` (ou política equivalente no painel).
- [x] `logrotate -d` sem erros (com `sudo`; ver secção acima para interpretação).
- [x] `git grep` (raiz + v2) sem segredos em tracked files.

**Validação 2026-04-11:** `/etc/logrotate.d/aquaiot-v2` presente e **idêntico** ao ficheiro do repo (`cmp`); todos os paths de log referidos no conf **existem** no servidor; script `install-logrotate-aquaiot.sh` com `bash -n` OK.

### Verificação A1.3 (repo — padrões sensíveis)

Comandos corridos no workspace (sem resultados em ficheiros versionados para os padrões usados):

- Raiz `hmlg.aquaiot.com.br`: `git grep -nE 'sk-ant-api[0-9]|BEGIN (RSA |OPENSSH )PRIVATE|DB_PASS=[^$]'` em `*.php` `*.js` `*.json` `*.md` `*.sql`
- Repo `aquaiot-v2/`: o mesmo `git grep`

**Nota:** `.env` real não está no Git; continuar a usar `chmod` restrito em `private/.env`.
