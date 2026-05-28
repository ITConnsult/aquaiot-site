# Uptime Kuma — montar servidor e configurar monitores AquaIOT

Guia prático para subir um servidor dedicado de monitoramento com Uptime Kuma e ligar ao endpoint:

- `https://aquaiot.com.br/aquaiot-v2/api/health.php?secret=...&strict=1`

---

## 1) Arquitetura recomendada

- **1 VM pequena dedicada** (não no mesmo host da aplicação principal).
- **Docker + Docker Compose** para o Uptime Kuma.
- **Nginx/Caddy** na frente com TLS (Let's Encrypt).
- **Firewall** abrindo apenas `22`, `80`, `443`.
- **Backups diários** do volume de dados do Kuma.

Motivo: se o servidor do app cair, o monitor deve continuar no ar para detectar a queda.

---

## 2) Requisitos mínimos

- Ubuntu 22.04 LTS (ou Debian 12+)
- 1 vCPU, 1 GB RAM, 20 GB disco (início)
- DNS apontado para o monitor (ex.: `status.aquaiot.com.br`)
- E-mail/SMTP ou webhook (Telegram/Slack/Discord) para alertas

---

## 3) Provisionamento do servidor (base)

## Atualizar sistema

```bash
sudo apt update && sudo apt -y upgrade
sudo timedatectl set-timezone America/Sao_Paulo
```

## Instalar Docker e Compose plugin

### Opção recomendada (Ubuntu e Debian): script oficial

```bash
curl -fsSL https://get.docker.com | sudo sh
sudo docker --version
sudo docker compose version
```

### Alternativa (repositório APT manual)

Use **Ubuntu** ou **Debian** conforme `ID` em `/etc/os-release` — não misture `.../linux/ubuntu` num host Debian (vai dar `404` em `apt update`).

**Ubuntu**

```bash
sudo apt -y install ca-certificates curl gnupg
sudo install -m 0755 -d /etc/apt/keyrings
curl -fsSL https://download.docker.com/linux/ubuntu/gpg | sudo gpg --dearmor -o /etc/apt/keyrings/docker.gpg
sudo chmod a+r /etc/apt/keyrings/docker.gpg
echo \
  "deb [arch=$(dpkg --print-architecture) signed-by=/etc/apt/keyrings/docker.gpg] https://download.docker.com/linux/ubuntu \
  $(. /etc/os-release && echo "$VERSION_CODENAME") stable" | \
  sudo tee /etc/apt/sources.list.d/docker.list > /dev/null
sudo apt update
sudo apt -y install docker-ce docker-ce-cli containerd.io docker-buildx-plugin docker-compose-plugin
```

**Debian**

```bash
sudo apt -y install ca-certificates curl gnupg
sudo install -m 0755 -d /etc/apt/keyrings
curl -fsSL https://download.docker.com/linux/debian/gpg | sudo gpg --dearmor -o /etc/apt/keyrings/docker.gpg
sudo chmod a+r /etc/apt/keyrings/docker.gpg
echo \
  "deb [arch=$(dpkg --print-architecture) signed-by=/etc/apt/keyrings/docker.gpg] https://download.docker.com/linux/debian \
  $(. /etc/os-release && echo "$VERSION_CODENAME") stable" | \
  sudo tee /etc/apt/sources.list.d/docker.list > /dev/null
sudo apt update
sudo apt -y install docker-ce docker-ce-cli containerd.io docker-buildx-plugin docker-compose-plugin
```

Se o `apt update` falhar com `Release file` / `404` no codename (ex.: Debian testing), use o script `get.docker.com` acima ou fixe o codename suportado pelo repositório Docker (muitas vezes `bookworm`) conforme o wiki do Docker.

## Firewall (UFW)

```bash
sudo ufw allow OpenSSH
sudo ufw allow 80/tcp
sudo ufw allow 443/tcp
sudo ufw --force enable
sudo ufw status
```

---

## 4) Subir Uptime Kuma com Docker

Criar diretório do serviço:

```bash
sudo mkdir -p /opt/uptime-kuma
sudo chown -R $USER:$USER /opt/uptime-kuma
cd /opt/uptime-kuma
```

Criar `compose.yml`:

```yaml
services:
  uptime-kuma:
    # Para novas instalações na série 1.x, prefira pinar a versão (ex.: 1.23.17) em vez de `:1`.
    image: louislam/uptime-kuma:1.23.17
    container_name: uptime-kuma
    restart: always
    volumes:
      - ./data:/app/data
    ports:
      - "127.0.0.1:3001:3001"
```

Subir:

```bash
docker compose up -d
docker ps
```

> O bind em `127.0.0.1` evita exposição direta da porta do Kuma.

---

## 5) Reverse proxy + HTTPS

No Debian/Ubuntu o Nginx lê ficheiros em `/etc/nginx/sites-available/` e activa-os com um link simbólico em `/etc/nginx/sites-enabled/`.

1) Instalar Nginx + Certbot:

```bash
sudo apt -y install nginx certbot python3-certbot-nginx
```

2) Criar o vhost (substitua o domínio se for outro):

```bash
sudo nano /etc/nginx/sites-available/uptime-kuma.conf
```

Cole **apenas** o bloco `server { ... }` abaixo (é o conteúdo do ficheiro, não vai dentro de `nginx { }`):

```nginx
server {
    listen 80;
    server_name status.aquaiot.com.br;
    location / {
        proxy_pass http://127.0.0.1:3001;
        proxy_http_version 1.1;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto $scheme;
        proxy_set_header Upgrade $http_upgrade;
        proxy_set_header Connection "upgrade";
    }
}
```

3) Activar o site e recarregar o Nginx:

```bash
sudo ln -sf /etc/nginx/sites-available/uptime-kuma.conf /etc/nginx/sites-enabled/uptime-kuma.conf
sudo nginx -t && sudo systemctl reload nginx
```

4) Emitir HTTPS (DNS `status.aquaiot.com.br` já deve apontar para este servidor; porta 80 aberta):

```bash
sudo certbot --nginx -d status.aquaiot.com.br
```

---

## 6) Hardening mínimo do servidor de monitor

- Criar usuário admin normal e desativar login root por senha.
- SSH por chave, opcionalmente trocar porta e usar fail2ban.
- Atualizações automáticas de segurança:

```bash
sudo apt -y install unattended-upgrades
sudo dpkg-reconfigure --priority=low unattended-upgrades
```

- Não publicar a URL de monitor privado publicamente (principalmente se tiver endpoints internos).

---

## 7) Primeira configuração no Uptime Kuma

Ao abrir `https://status.aquaiot.com.br`:

1. Criar usuário admin.
2. Em **Settings → General**:
   - Timezone: `America/Sao_Paulo`
   - Language: `Portuguese (Brazil)` (opcional)
3. Em **Settings → Notifications**:
   - configurar pelo menos 2 canais (ex.: E-mail + Telegram/Discord)
   - usar **Test** para validar entrega.

---

## 8) Monitores recomendados para AquaIOT

## 8.1 API Health estrito (principal)

- **Type:** HTTP(s)
- **URL:** `https://aquaiot.com.br/aquaiot-v2/api/health.php?secret=SEU_SECRET&strict=1`
- **Interval:** 60s (ou 120s se preferir menos ruído)
- **Retries:** 2
- **Resend Interval:** 0 (padrão) ou conforme política
- **Accepted Status Codes:** 200-299 (padrão)
- **Keyword:** vazio (não usar com `strict=1`)

Com isso:
- `200` = saudável
- `503` = degradado/indisponível (dispara alerta)

## 8.2 Homepage/Landing (disponibilidade externa)

- **URL:** `https://aquaiot.com.br/`
- Interval: 60s/120s

## 8.3 Login app v2 (opcional)

- **URL:** `https://aquaiot.com.br/aquaiot-v2/login.php`
- objetivo: detectar erro de rota/vhost/rewrite separado do health

---

## 9) Política de alerta (recomendação)

- Alertar em falha após **2 tentativas**.
- Escalonamento:
  - imediato em canal técnico (Telegram/Discord)
  - e-mail para gestão se > 15 min
- Mensagem de incidente incluir:
  - URL do monitor
  - timestamp
  - status code
  - link para runbook (`deploy/concluido/MONITOR-HEALTH.md`)

---

## 10) Teste de falha controlada (go-live)

Antes de considerar pronto:

1. Confirmar baseline `200/ok`.
2. Parar temporariamente `aquaiot-mqtt` (Supervisor).
3. Validar que o monitor principal vira **DOWN** com `503` após expirar `HEALTHCHECK_MAX_MQTT_COLLECTOR_SEC`.
4. Subir serviço novamente.
5. Confirmar retorno para **UP** e notificação de recovery.

Resultado esperado já validado em produção: `503 degraded` ao parar MQTT e `200 ok` após restart.

---

## 11) Backup e recuperação

## Backup diário do volume

```bash
cd /opt/uptime-kuma
tar -czf "/opt/uptime-kuma/backup-$(date +%F).tar.gz" data
```

Automatizar com cron diário e retenção (ex.: 14 dias).

## Restore

1. Parar container: `docker compose down`
2. Restaurar pasta `data/`
3. Subir novamente: `docker compose up -d`

---

## 12) Operação contínua

### 12.1 Atualização dentro da mesma major (patch/minor)

Isto aplica-se quando **não** há salto de major (ex.: continuar em `1.23.x`).

```bash
cd /opt/uptime-kuma
docker compose pull
docker compose up -d
```

### 12.2 Upgrade major v1 → v2 (ex.: `1.23.17` → `2.2.1`)

Isto é uma **major** com migração de dados. Leia também o guia oficial:

- [Migration From v1 To v2 (Wiki)](https://github.com/louislam/uptime-kuma/wiki/Migration-From-v1-To-v2)

**Pré-checks importantes**

- Faça **backup** da pasta `data/` (não pule).
- No `compose.yml`, remova overrides “estranhos” herdados de templates antigos (Portainer costuma injetar `entrypoint:` / `command:` / variáveis `NODE_VERSION` etc.). Para v2, o compose deve ser **simples** (como o exemplo deste documento): só `image`, `restart`, `volumes`, `ports`.
- Evite imagens `*-rootless` na migração v1→v2 (o wiki avisa que costuma dar problema).

**Passo a passo (Docker Compose)**

```bash
cd /opt/uptime-kuma

# 1) Parar
docker compose down

# 2) Backup (ajuste o destino se quiser)
tar -czf "/opt/uptime-kuma/backup-pre-v2-$(date +%F-%H%M).tar.gz" data

# 3) Editar compose.yml e trocar a imagem para v2 (recomendado pinar a versão exata)
#    image: louislam/uptime-kuma:2.2.1
#    (alternativa: louislam/uptime-kuma:2  => último 2.x estável)

# 4) Baixar a nova imagem e subir
docker compose pull
docker compose up -d

# 5) Acompanhar migração (pode demorar; não interrompa)
docker compose logs -f --tail=200
```

**Validação pós-upgrade**

- Abrir a UI e confirmar versão em **Settings → About** (deve mostrar `2.2.1` se fixou o pin).
- Confirmar monitores principais (HTTP do `health.php?strict=1`, landing, etc.).
- Confirmar notificações com **Test**.

**Rollback (se der errado)**

1. `docker compose down`
2. Restaurar o tarball do passo (2) por cima de `data/`
3. Voltar `image:` para `louislam/uptime-kuma:1.23.17`
4. `docker compose pull && docker compose up -d`

### 12.3 Logs rápidos

```bash
docker logs --tail 200 uptime-kuma
```

- Rever monitores/thresholds trimestralmente conforme mudanças de arquitetura.

---

## 13) Checklist rápido de go-live

### 13.1 AquaIOT — healthcheck (já validado em produção)

- [x] Monitor principal `health.php?secret=...&strict=1` coerente com degradação real (`HTTP 503` quando stale)
- [x] Teste de falha controlada (MQTT) com retorno a `HTTP 200` após recovery

### 13.2 Servidor Uptime Kuma — go-live do monitor (pendente até existir a VM)

- [ ] DNS `status.aquaiot.com.br` apontando para a VM
- [ ] TLS válido (Let's Encrypt)
- [ ] 2 canais de notificação testados
- [ ] Monitor principal `health.php?secret=...&strict=1` criado no Kuma (intervalo 60s/120s)
- [ ] Teste de notificação (DOWN/UP) validado no canal real
- [ ] Backup diário do `data/` configurado
- [ ] Responsáveis e contacto de plantão documentados

---

## 14) Conclusão — o que está “fechado” vs o que falta

### 14.1 Fechado e validado (AquaIOT — healthcheck `strict=1`)

Isto é o contrato de incidente que o Uptime Kuma deve observar quando existir a VM de monitor.

Endpoint:

- `https://aquaiot.com.br/aquaiot-v2/api/health.php?secret=...&strict=1`

Evidências práticas:

- Baseline consistente (`HTTP 200`, `status=ok`, `issues=[]`) em janelas de 10 minutos.
- Falha controlada ao parar o coletor MQTT no Supervisor:
  - após ultrapassar `HEALTHCHECK_MAX_MQTT_COLLECTOR_SEC` (default 600s), o endpoint passou a `HTTP 503` com `status=degraded` e `issues=['mqtt_collector_stale']`.
  - após restart do Supervisor, regressão para `HTTP 200` e `status=ok`.

### 14.2 Pendente até existir o servidor do Uptime Kuma

Quando a VM existir, execute o checklist **13.2** e marque os itens. O Kuma passa a ser “validado” quando:

- DNS/TLS OK
- monitores criados (principalmente o `strict=1`)
- notificações testadas (DOWN/UP)
- backup do `data/` agendado

### 14.3 Upgrade v1 → v2 do Kuma

O procedimento está na secção **12.2** e deve ser executado com backup + acompanhamento de logs. Depois do upgrade, volte a correr o checklist **13.2** e um **Test notification**.
