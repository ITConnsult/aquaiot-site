# API Parceiros — acesso a equipamentos por `sistema_codigo` (solução completa)

Documento de **deploy futuro**. Especificação para integradores/parceiros consumirem dados AquaIOT via API M2M, com **controle explícito de quais equipamentos** cada parceiro pode acessar.

**Decisões de produto (fixas neste plano):**

| Decisão | Escolha |
|---------|---------|
| Escopo de vínculo | **Por equipamento** (`sistema_codigo` em `aq_condominio_sistemas`) |
| Escopo funcional | **Completo** — API v1, admin, portal parceiro, webhooks, sandbox, auditoria |
| Auth M2M | API Key (Bearer) + rotação; OAuth2 client credentials opcional na fase 3 |
| Escrita | Fase 2+ (config/I/O); MVP = leitura + webhooks de alerta |

**Como usar:** implementar por fases (F1 → F4). Executar SQL em homolog antes de produção. Marcar checkboxes ao concluir.

---

## 1. Contexto — o que existe hoje

A API atual (`/aquaiot-v2/api/?action=...`) é **monolítica**, autenticada por **sessão PHP** (`aqsid`) + **CSRF**. Não serve integração server-to-server.

| Peça existente | Reutilização |
|----------------|--------------|
| `sistema_codigo` | ID canônico do equipamento (Monitron / MCX / rede) |
| `aq_condominio_sistemas` | Metadados do equipamento (alias, `tipo_hardware`, condomínio) |
| `aq_permissoes` + `aq_perfis_acoes` + `ACOES_CATALOGO` | Modelo de permissões granulares — espelhar para parceiro |
| `api/actions/client.php` | Lógica de `status`, `nivel`, `consumo`, `eventos`, etc. |
| `rl_check()` / `aq_config` | Rate limit |
| `audit_log()` | Trilha de auditoria |
| Webhook Z-API (`ZAPI_WEBHOOK_SECRET`) | Padrão de validação inbound |

**Não existe:** entidade parceiro, API key, rota `/api/v1/`, portal parceiro, webhooks outbound.

**`vendedor`** (flag em `aq_clientes`) é **apenas comercial** (orçamentos) — não confundir com parceiro técnico.

---

## 2. Arquitetura alvo

```mermaid
flowchart TB
    subgraph externos [Integradores]
        ERP["ERP / administradora"]
        IoT["Plataforma IoT"]
    end

    subgraph aquaiot [AquaIOT]
        V1["/api/v1/*"]
        Auth["PartnerAuthMiddleware"]
        Scope["PartnerScopeService"]
        Handlers["TelemetryService reutiliza client.php"]
        WH["WebhookDispatcher"]
        Admin["Admin: parceiros + equipamentos"]
        Portal["portal-parceiro"]
    end

    subgraph dados [Dados]
        P["aq_parceiros"]
        PS["aq_parceiro_sistemas"]
        PK["aq_parceiro_api_keys"]
        PA["aq_parceiro_acoes"]
        CS["aq_condominio_sistemas"]
    end

    ERP --> V1
    IoT --> V1
    V1 --> Auth --> Scope
    Scope --> PS
    Scope --> PA
    Handlers --> Monitron["Monitron API"]
    Handlers --> MCX["mcx_leituras"]
    WH --> ERP
    Admin --> P & PS & PK
    Portal --> V1
    PS --> CS
```

### Princípios

1. **Toda request** identifica `parceiro_id` pela API key.
2. **Todo `sistema_codigo`** na URL é validado em `aq_parceiro_sistemas` (ativo).
3. **Toda ação** é validada contra `aq_parceiro_acoes` (catálogo espelhado de `ACOES_CATALOGO`, subset parceiro).
4. Parceiro **nunca** vê equipamento fora da lista concedida pelo admin AquaIOT.
5. Respostas **versionadas** (`/api/v1/`) — breaking changes só em `/v2/`.
6. **Sem sessão/CSRF** na v1; CORS restrito a origens cadastradas por parceiro (portal).

---

## 3. Modelo de dados

Script SQL: **`deploy/sql/api-parceiros-completo.sql`**

### Tabelas principais

| Tabela | Função |
|--------|--------|
| `aq_parceiros` | Cadastro do integrador (nome, CNPJ, contato, ambiente sandbox/prod) |
| `aq_parceiro_sistemas` | **Vínculo parceiro ↔ equipamento** (`sistema_codigo`, único por par) |
| `aq_parceiro_api_keys` | Chaves M2M (hash SHA-256, prefixo visível, expiração, revogação) |
| `aq_parceiro_acoes` | Ações permitidas por parceiro (ou via `aq_parceiro_perfis`) |
| `aq_parceiro_perfis` | Templates reutilizáveis (ex.: `leitura_basica`, `operacao_completa`) |
| `aq_parceiro_perfil_acoes` | Ações do perfil template |
| `aq_parceiro_webhooks` | URL + secret HMAC + eventos subscritos |
| `aq_parceiro_webhook_entregas` | Fila/log de entregas (retry) |
| `aq_parceiro_api_log` | Audit de requests (IP, endpoint, sistema, latência, status) |
| `aq_parceiro_origens_cors` | Origens permitidas para portal/API browser (opcional) |

### Vínculo por equipamento

```
Parceiro "IntegraCondomínios"
  ├── sistema_codigo 1001  (alias: Reservatório Torre A)
  ├── sistema_codigo 1002  (alias: Bomba bloco B)
  └── sistema_codigo 2045  (alias: MCX cond. Beta)

Parceiro "OutroIntegrador"
  └── sistema_codigo 2045  (apenas este)
```

**Regra:** inserção em `aq_parceiro_sistemas` só aceita `sistema_codigo` existente e ativo em `aq_condominio_sistemas`. FK lógica (MySQL pode não ter FK cross-schema em prod — validar em PHP).

### Perfis sugeridos (seed)

| Slug | Ações |
|------|-------|
| `leitura_basica` | `status`, `nivel`, `consumo`, `eventos` |
| `monitoramento` | leitura_basica + `dashboard`, `alertas_get`, `autonomia_get` |
| `operacao` | monitoramento + `io_config_get`, `sistema_config` (fase 2) |
| `financeiro` | `fatura_listar`, `fatura_download`, `resumo_mensal_listar` (se contrato permitir) |

Admin atribui perfil ao parceiro **ou** lista custom de ações.

---

## 4. Autenticação e segurança

### API Key (F1 — obrigatório)

- Geração: `aq_live_` + 32 bytes base64url; armazenar **apenas hash** (`hash('sha256', $key)`).
- Header: `Authorization: Bearer aq_live_xxxx` ou `X-API-Key`.
- Metadados: `parceiro_id`, `nome` (ex.: "Produção ERP"), `ambiente` (`live`|`sandbox`), `expira_em`, `revogado_em`, `ultimo_uso_em`, `ultimo_ip`.
- Rotação: admin gera nova key → grace period 7 dias → revoga antiga.

### Rate limit

| Nível | Default | Config |
|-------|---------|--------|
| Por API key | 120 req/min | `aq_parceiro_api_keys.rate_limit_rpm` |
| Por parceiro (global) | 600 req/min | `aq_parceiros.rate_limit_rpm` |
| Por `sistema_codigo` | 30 req/min | evitar polling agressivo |

Usar `rl_check()` existente com chave `partner:{key_id}` e `partner:{parceiro_id}:sys:{codigo}`.

### Sandbox

- Parceiro com `ambiente=sandbox` só acessa equipamentos marcados `sandbox=1` em `aq_parceiro_sistemas`.
- Keys prefix `aq_test_`; dados sintéticos ou subset fixo de sistemas demo (`AQUAIOT_DEMO_SISTEMA_CODIGO`).

### LGPD / contrato

- [ ] Termo de parceria + DPA (operador/suboperador).
- [ ] Documentar finalidade e bases legais por tipo de dado exposto.
- [ ] Retenção de `aq_parceiro_api_log` (ex.: 90 dias) — alinhar com `C1-RETENCAO-DADOS.md`.
- [ ] Não expor PII de moradores/síndicos na API de telemetria (default).

### OAuth2 client credentials (F3 — opcional)

Para parceiros que exigem padrão OAuth: client_id + client_secret → token JWT curto (15 min). API keys permanecem para integrações simples.

---

## 5. API REST v1 — contrato

**Base URL produção:** `https://aquaiot.com.br/aquaiot-v2/api/v1/`  
**Base URL homolog:** `https://hmlg.aquaiot.com.br/aquaiot-v2/api/v1/`

**Formato:** JSON, UTF-8, ISO 8601 para datas.

**Erros padrão:**

```json
{
  "error": {
    "code": "FORBIDDEN_SYSTEM",
    "message": "Equipamento não autorizado para este parceiro",
    "request_id": "req_abc123"
  }
}
```

### Endpoints — F1 (leitura)

| Método | Path | Descrição | Ação interna |
|--------|------|-----------|--------------|
| GET | `/v1/me` | Dados do parceiro + limites | — |
| GET | `/v1/systems` | Lista equipamentos autorizados | — |
| GET | `/v1/systems/{codigo}` | Metadados do equipamento | — |
| GET | `/v1/systems/{codigo}/status` | Status tempo real | `status` |
| GET | `/v1/systems/{codigo}/dashboard` | Painel alarmes | `dashboard` |
| GET | `/v1/systems/{codigo}/nivel` | Nível reservatório(s) | `nivel` |
| GET | `/v1/systems/{codigo}/consumo` | Consumo / série | `consumo` |
| GET | `/v1/systems/{codigo}/eventos` | Eventos recentes | `eventos` |
| GET | `/v1/systems/{codigo}/alertas` | Alertas ativos | `alertas_get` |
| GET | `/v1/systems/{codigo}/autonomia` | Autonomia hídrica | `autonomia_get` |

Query params comuns: `?from=`, `?to=`, `?limit=` (onde aplicável).

### Endpoints — F2 (configuração / escrita controlada)

| Método | Path | Ação interna |
|--------|------|--------------|
| GET | `/v1/systems/{codigo}/io-config` | `io_config_get` |
| GET | `/v1/systems/{codigo}/config` | `sistema_config` |
| PATCH | `/v1/systems/{codigo}/config` | subset seguro (requer ação explícita + audit) |

Escritas: **opt-in** por parceiro; default negado.

### Endpoints — F2 (webhooks)

| Método | Path | Descrição |
|--------|------|-----------|
| GET | `/v1/webhooks` | Listar subscrições |
| POST | `/v1/webhooks` | Criar (URL, eventos, secret) |
| DELETE | `/v1/webhooks/{id}` | Remover |

**Eventos outbound:**

- `alert.disparado`
- `alert.resolvido`
- `system.offline`
- `system.online`
- `nivel.critico` (threshold configurável)

Entrega: POST JSON + header `X-AquaIOT-Signature: sha256=...` (HMAC do body com webhook secret). Retry: 3 tentativas, backoff exponencial, log em `aq_parceiro_webhook_entregas`.

### Endpoints — Admin (sessão existente)

Prefixo `admin_parceiro_*` em `api/actions/admin_parceiros.php`:

| Action | Função |
|--------|--------|
| `admin_parceiro_listar` | Lista parceiros |
| `admin_parceiro_salvar` | CRUD parceiro |
| `admin_parceiro_sistemas_listar` | Equipamentos do parceiro |
| `admin_parceiro_sistema_vincular` | Adiciona `sistema_codigo` |
| `admin_parceiro_sistema_desvincular` | Remove vínculo |
| `admin_parceiro_api_key_criar` | Gera key (retorna **uma vez** em claro) |
| `admin_parceiro_api_key_revogar` | Revoga |
| `admin_parceiro_acoes_salvar` | Perfil/ações |
| `admin_parceiro_log_listar` | Audit API |

Requer `require_admin_painel_full()` ou nova ACL `admin_parceiros`.

### Endpoints — Portal parceiro (F3)

Sessão própria ou login vinculado a `aq_parceiro_usuarios` (tabela opcional F3):

| Action | Função |
|--------|--------|
| `parceiro_me` | Perfil + uso |
| `parceiro_systems` | Equipamentos (read-only) |
| `parceiro_api_keys` | Listar keys (sem secret) |
| `parceiro_usage` | Gráfico consumo API |

---

## 6. Implementação — estrutura de ficheiros

```
public_html/aquaiot-v2/
  api/
    v1/
      index.php              # Router v1 (sem session/CSRF)
    actions/
      admin_parceiros.php    # Admin CRUD
      partner_portal.php     # Portal parceiro (F3)
    action_groups/
      40-parceiros.php
  lib/
    Partner/
      PartnerAuth.php        # Bearer / hash lookup
      PartnerScope.php       # sistema_codigo + acoes
      PartnerRateLimit.php
      PartnerWebhookDispatcher.php
      TelemetryService.php   # Extrai lógica de client.php
  includes/admin_tabs/
    tab_parceiros.php
  assets/js/
    admin-parceiros.js
  portal-parceiro.php        # UI parceiro (F3)
  docs/
    api-v1-openapi.yaml      # Contrato OpenAPI
```

### Refactor necessário

Extrair de `api/actions/client.php` funções puras para `TelemetryService`:

- `getStatus(int $codigo): array`
- `getNivel(int $codigo, ...): array`
- `getConsumo(int $codigo, ...): array`
- etc.

`client.php` passa a chamar `TelemetryService` + `require_perm()` (portal).  
`api/v1/` chama `TelemetryService` + `PartnerScope` (parceiro).

---

## 7. Fases de deploy

### F1 — Fundação (2–3 semanas)

- [x] Executar `deploy/sql/api-parceiros-completo.sql` em homolog *(2026-07-23)*
- [x] `PartnerAuth`, `PartnerScope`, router `/api/v1/`
- [x] Endpoints leitura F1 (tabela acima)
- [x] Admin: CRUD parceiro + vínculo equipamento + API keys *(actions `admin_parceiro_*` + UI legado `tab_parceiros` + AdminLTE `#sec-parceiros`, 2026-07-23)*
- [x] Rate limit + `aq_parceiro_api_log`
- [x] OpenAPI v1 + exemplos cURL *(homolog: `docs/api-v1-openapi.yaml`; smoke `deploy/scripts/smoke-partner-api.sh`)*
- [x] Testes: key inválida, sistema não vinculado, ação negada, happy path *(smoke script)*

**Critério de aceite:** parceiro de teste consulta `status` e `nivel` só dos `sistema_codigo` vinculados. ✅ Homolog (piloto `piloto-hmlg`, sistema 431).

**Pendências operacionais F1:** ver `API-PARCEIROS-PENDENCIAS.md` (Nginx rewrite, promoção a prod, docs públicas).

**Nota Nginx:** URLs “bonitas” `/api/v1/me` ainda precisam de rewrite; até lá use:
`GET …/api/v1/index.php?route=/me` com `Authorization: Bearer aq_live_…`.

**Snippet Nginx sugerido:**
```nginx
location /aquaiot-v2/api/v1/ {
    try_files $uri $uri/ /aquaiot-v2/api/v1/index.php?$query_string;
}
# Alternativa: rewrite para index.php?route=
# rewrite ^/aquaiot-v2/api/v1/(.*)$ /aquaiot-v2/api/v1/index.php?route=/$1 last;
```

### F2 — Webhooks + escrita opcional (2 semanas)

- [x] CRUD webhooks (admin + API v1) *(homolog 2026-07-23)*
- [x] Dispatcher no fluxo de alertas existente (`aq_alertas_disparados` via `registrarAlerta` + `coletor_rede` wan_offline)
- [x] PATCH config (subset) com audit reforçado *(`sistema_config_patch` → thresholds/autonomia/WAN em `aq_alertas`; audit `partner_config_patch`)*
- [x] Dashboard admin: uso API / erros 403 *(KPI 24h + top paths na aba Parceiros; `admin_parceiro_stats`)*

**Nota F2 webhooks:** secret HMAC em `signing_secret` (mostrado 1×); header `X-AquaIOT-Signature: sha256=…`; retries em `cron_alertas` via `PartnerWebhook::processRetries()`.

**Nota F2 PATCH:** não escreve Monitron/I/O — só campos em `PartnerTelemetry::CONFIG_PATCH_ALLOW`.

### F3 — Portal parceiro + sandbox (2 semanas)

- [x] `portal-parceiro.php` (login, equipamentos, docs, keys read-only) *(homolog 2026-07-23)*
- [x] Ambiente sandbox + keys `aq_test_` *(smoke key + vínculo sandbox no piloto)*
- [x] `aq_parceiro_usuarios` (login e-mail do parceiro)
- [x] CORS por origem cadastrada *(`PartnerCors` + admin CRUD)*

### F4 — OAuth2 + hardening (1–2 semanas)

- [ ] Client credentials (opcional por parceiro)
- [ ] Rotação automática lembrete (e-mail 30 dias antes expiração key)
- [ ] Métricas Prometheus/Grafana ou export admin
- [ ] Pen test checklist / revisão LGPD

### F5 — White label portal (parceiro com a cara da empresa)

Levantamento completo: **`API-PARCEIROS-F5-WHITE-LABEL.md`**

- [x] F5.1 portal: logo/cores no `portal-parceiro.php` (admin) *(2026-07-23)*
- [x] F5.1d dashboard: `login.php?p=` + `dashboard.php` / `dashboard_nivel.php` *(2026-07-23)*
- [ ] F5.1b: self-service no portal + docs `?p=slug`
- [ ] F5.2: domínio/host custom (DNS + TLS)

**Total estimado F1–F4:** 7–9 semanas (1 dev), ou 4–5 semanas com 2 devs em paralelo (F1 backend + F1 admin UI).  
**F5.1:** +3–5 dias após decisões D1–D7 no doc F5.

---

## 8. Checklist de deploy produção

### Pré-deploy

- [x] Migração SQL em homolog validada *(2026-07-23)*
- [x] Smoke: `deploy/scripts/smoke-partner-api.sh` *(homolog OK)*
- [x] Nginx: location `/aquaiot-v2/api/v1/` → `api/v1/index.php` *(hmlg + prod try_files)*
- [x] `.env`: `PARTNER_API_ENABLED=1`, `PARTNER_SANDBOX_ENABLED=1` *(prod private/.env)*
- [ ] Documentação entregue ao primeiro parceiro piloto

### Deploy

- [x] Backup DB *(private/backups/pre-partner-20260723-*.sql)*
- [x] SQL + deploy código *(script `cutover-partner-api-prod.sh`)*
- [x] Deploy código + bump `AQV2_ADMIN_ASSETS_VER` *(88)*
- [ ] Criar vínculo 1–2 equipamentos reais no admin
- [x] Gerar key produção *(servidor `/tmp/aq_partner_prod_key.txt` — mover para cofre)*

### Pós-deploy

- [ ] Monitorar `aq_parceiro_api_log` 24h
- [ ] Verificar rate limit não bloqueia uso legítimo
- [ ] Revisar latência Monitron (polling parceiro)
- [ ] Atualizar `deploy/pendente/README.md` → mover para `concluido/` quando F4/fechado

---

## 9. Variáveis de ambiente

```env
# API Parceiros
PARTNER_API_ENABLED=1
PARTNER_SANDBOX_ENABLED=1
PARTNER_DEFAULT_RATE_RPM=120
PARTNER_WEBHOOK_TIMEOUT_SEC=10
PARTNER_WEBHOOK_MAX_RETRIES=3
PARTNER_LOG_RETENTION_DAYS=90
```

---

## 10. Riscos e mitigações

| Risco | Mitigação |
|-------|-----------|
| Polling excessivo Monitron | Rate limit por sistema; doc recomenda intervalo ≥ 60s |
| Vazamento cross-parceiro | Testes automatizados de scope; code review obrigatório em `PartnerScope` |
| Key vazada | Revogação imediata no admin; prefixo identificável; log por IP |
| Dados pessoais | Payload v1 só telemetria; sem nomes de moradores |
| Monólito cresce | `TelemetryService` isolado; v1 em router separado |

---

## 11. Referências internas

| Documento | Relação |
|-----------|---------|
| `deploy/sql/api-parceiros-completo.sql` | Schema |
| `public_html/aquaiot-v2/api/index.php` | ACL atual (`require_perm`) |
| `public_html/aquaiot-v2/api/actions/client.php` | Handlers telemetria |
| `public_html/aquaiot-v2/api/actions/admin_sistemas.php` | `ACOES_CATALOGO` |
| `deploy/pendente/C1-RETENCAO-DADOS.md` | Retenção logs |
| `deploy/concluido/CODE-REVIEW-API.md` | Padrões novas actions |

---

*Criado: 2026-06-01 · Actualizado: 2026-07-23 · Status: **F1 homolog completo (API + admin UI legado/LTE)**; prod e Nginx pendentes — ver `API-PARCEIROS-PENDENCIAS.md` · Vínculo: **por equipamento (`sistema_codigo`)** · Escopo: **completo (F1–F4)***
