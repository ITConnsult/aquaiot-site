# Checklist pós-ajustes de seguranca (0-7 dias)

Checklist rapido para homolog/producao apos hardening de IP real, contato e healthcheck.

## 1) Variaveis de ambiente

- [ ] `APP_ENV=production` (ou `staging` em homolog)
- [ ] `TRUSTED_PROXY_CIDRS` definido com Cloudflare/proxies internos
- [ ] `HEALTHCHECK_SECRET` definido (sem versionar)

## 2) Healthcheck operacional

- [ ] Endpoint minimo responde 200:

```bash
curl -fsS "https://aquaiot.com.br/aquaiot-v2/api/health.php"
```

- [ ] Endpoint estrito responde com detalhes:

```bash
curl -fsS "https://aquaiot.com.br/aquaiot-v2/api/health.php?secret=SEU_SECRET&strict=1"
```

- [ ] (Opcional/recomendado) Em Uptime Kuma, monitor HTTP configurado com URL:
  - `https://aquaiot.com.br/aquaiot-v2/api/health.php?secret=SEU_SECRET&strict=1`
- [ ] Política: HTTP 503 = DOWN (sem keyword quando usar strict)

## 3) Smoke API

- [ ] Smoke minimo (health):

```bash
export AQ_SMOKE_BASE_URL="https://aquaiot.com.br/aquaiot-v2"
export AQ_SMOKE_HEALTHCHECK_SECRET="SEU_SECRET"
bash deploy/scripts/smoke-api.sh
```

- [ ] Smoke autenticado (opcional, recomendado):

```bash
export AQ_SMOKE_BASE_URL="https://aquaiot.com.br/aquaiot-v2"
export AQ_SMOKE_HEALTHCHECK_SECRET="SEU_SECRET"
export AQ_SMOKE_EMAIL="..."
export AQ_SMOKE_PASSWORD="..."
export AQ_SMOKE_SISTEMA="123"
bash deploy/scripts/smoke-api.sh
```

## 4) Formulario de contato

- [ ] Envio legitimo funciona sem erro 403.
- [ ] Mensagem sem token CSRF retorna `Pedido não autorizado`.
- [ ] `Origin`/`Referer` invalido continua bloqueado.
- [ ] E-mail de contato registra IP real do cliente (nao do proxy).

## 5) Verificacao de seguranca API

- [ ] Erros 5xx em `rede`/`orcamento`/`admin_sistemas` (ex.: perfil) nao expõem `getMessage()` ao cliente.
- [ ] Detalhe tecnico dos erros permanece no `error_log`.
- [ ] CORS nao devolve `Access-Control-Allow-Origin` para `localhost` em producao.

## 6) Encerramento

- [ ] Registrar data da validacao no ticket/changelog interno.
- [ ] Se houve ajuste manual de CIDR, atualizar `TRUSTED_PROXY_CIDRS` em todos os ambientes.
- [ ] Rodar gate local (smoke só se `AQ_SMOKE_BASE_URL` estiver definido):

```bash
bash deploy/scripts/ci-quality-gate.sh
# ou com smoke:
export AQ_SMOKE_BASE_URL="https://aquaiot.com.br/aquaiot-v2"
export AQ_SMOKE_HEALTHCHECK_SECRET="SEU_SECRET"
bash deploy/scripts/ci-quality-gate.sh
```

- [ ] Configurar segredos no GitHub Actions:
  - `AQ_SMOKE_BASE_URL`
  - `AQ_SMOKE_HEALTHCHECK_SECRET` (opcional, recomendado)
- [ ] Registrar no backlog de observabilidade externa se Uptime Kuma ainda não estiver disponível.
