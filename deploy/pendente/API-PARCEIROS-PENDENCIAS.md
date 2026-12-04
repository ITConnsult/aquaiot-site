# API Parceiros — estado e pendências (2026-07-23)

Documento operacional do que **já está em homolog** e do que **ainda falta**. Spec completa: `API-PARCEIROS-EQUIPAMENTOS.md`.

**Ambiente F1:** só `hmlg.aquaiot.com.br` (não promovido a produção).  
**Teste manual seu:** nenhum obrigatório neste momento — smoke API já passou; UI admin ligada no legado e no AdminLTE.

---

## 1. Feito em homolog (F1)

| Item | Onde |
|------|------|
| SQL `aq_parceiro*` (11 tabelas + perfis seed) | DB homolog via `deploy/sql/api-parceiros-completo.sql` |
| Auth / scope / rate limit / log / telemetria | `lib/Partner/*` |
| Router v1 | `api/v1/index.php` + `.htaccess` |
| Admin actions | `api/actions/admin_parceiros.php` + `api/action_groups/40-parceiros.php` |
| Aba admin legado | `includes/admin_tabs/tab_parceiros.php` + menu + `admin-parceiros.js` (assets ver **84**) |
| Seção AdminLTE | `admin_lte.php` → menu `parceiros` + `#sec-parceiros` |
| OpenAPI + cURL | `docs/api-v1-openapi.yaml`, `docs/api-v1-curl.md` |
| Smoke | `deploy/scripts/smoke-partner-api.sh` |
| Piloto | parceiro `piloto-hmlg` (id 1), sistema **431** |

### Como chamar a API (até haver Nginx rewrite)

Pretty URL `/api/v1/me` → **404** (sem rewrite no vhost).

Use:

```bash
curl -sS -H "Authorization: Bearer aq_live_…" \
  'https://hmlg.aquaiot.com.br/aquaiot-v2/api/v1/index.php?route=/me'
```

Equivalente com `__path` também aceite pelo router.

### Admin UI

- Legado: `admin.php` → sidebar **API Parceiros**
- LTE: `admin_lte.php` → mesmo módulo (reusa o markup do tab legado)

---

## 2. Pendente — ops / infra (bloqueia URLs bonitas e prod)

### 2.1 Nginx rewrite `/api/v1/` (Hestia — precisa root/sudo)

Conta `itconn13` **não** edita `/etc/nginx` sem senha. Snippet sugerido no vhost de **hmlg** e depois **prod**:

```nginx
# AquaIOT Partner API v1 — pretty URLs
location /aquaiot-v2/api/v1/ {
    try_files $uri /aquaiot-v2/api/v1/index.php?$is_args$args;
}

# Preferível: passar o path residual
# rewrite ^/aquaiot-v2/api/v1/(.*)$ /aquaiot-v2/api/v1/index.php?route=/$1 last;
```

Validar após reload:

```bash
curl -sS -o /dev/null -w '%{http_code}\n' \
  -H "Authorization: Bearer aq_live_…" \
  'https://hmlg.aquaiot.com.br/aquaiot-v2/api/v1/me'
# esperado: 200 (não 404)
```

### 2.2 Promoção a produção (quando decidir cutover F1)

- [ ] Backup DB produção
- [ ] Executar `deploy/sql/api-parceiros-completo.sql` em prod
- [ ] Rsync/código Partner + `api/v1/` + admin UI + bump assets
- [ ] Mesmo rewrite Nginx em `aquaiot.com.br`
- [ ] `.env`: `PARTNER_API_ENABLED=1` (e sandbox se quiser)
- [ ] Criar parceiro live + key; **não** reutilizar key de homolog
- [ ] Smoke em prod; monitorar `aq_parceiro_api_log` 24h

### 2.3 Runner de migração

- [ ] `php deploy/run_api_parceiros_migration.php` (ainda não criado; SQL manual ok)

### 2.4 Docs web-facing

- [ ] Confirmar se `…/aquaiot-v2/docs/api-v1-curl.md` é servido publicamente; se 403/404, espelhar em portal ou URL assinada

---

## 3. Pendente — produto F2 / F3 / F4

### F2 — Webhooks + escrita controlada

- [ ] CRUD webhooks (admin + API v1)
- [ ] Dispatcher ligado a `aq_alertas_disparados`
- [ ] PATCH config (subset) + audit reforçado
- [ ] Dashboard admin: uso API / erros 403 (hoje só lista últimos logs no detalhe do parceiro)

### F3 — Portal parceiro + sandbox

- [ ] `portal-parceiro.php` (login, equipamentos, docs, keys read-only)
- [ ] Keys `aq_test_` + ambiente sandbox operacional
- [ ] `aq_parceiro_usuarios`
- [ ] CORS por origem cadastrada

### F4 — OAuth2 + hardening

- [ ] OAuth2 client credentials (opcional)
- [ ] Lembrete rotação de key (e-mail ~30 dias)
- [ ] Métricas exportáveis
- [ ] Pen test / revisão LGPD (termo + DPA + retenção log)

Detalhe e critérios: secções 5–8 de `API-PARCEIROS-EQUIPAMENTOS.md`.

---

## 4. Outras pendências relacionadas (fora F2–F4, mas abertas)

| Item | Notas |
|------|--------|
| **MonitronAuth** retry 401 | Fix melhor só em **homolog**; promover a prod quando couber |
| **AdminLTE cutover** | Piloto LTE só homolog; legado (`admin.php`) continua canónico |
| **Claude prepaid no admin** | Status IG existe; UI dedicada de saldo prepaid ainda opcional |
| **App Review Instagram** | Fora do escopo Parceiros — ver `INSTAGRAM-POSTAGEM-AUTOMATICA.md` |

---

## 5. Ficheiros-chave (homolog)

```
public_html/public/aquaiot-v2/
  api/v1/index.php
  api/actions/admin_parceiros.php
  lib/Partner/
  includes/admin_tabs/tab_parceiros.php
  assets/js/admin-parceiros.js
  docs/api-v1-*.{yaml,md}
deploy/sql/api-parceiros-completo.sql
deploy/scripts/smoke-partner-api.sh
```

Workspace espelho de docs: `/home/itconn13/web/aquaiot.com.br/deploy/`.

---

## 6. Próximo passo sugerido (quando retomar)

1. Ops: aplicar rewrite Nginx em hmlg (5 min com sudo).
2. Decisão: promover F1 a produção **ou** arrancar F2 (webhooks).
3. Não misturar: não abrir portal (F3) antes de F1 estável em prod se já houver parceiro real.

*Actualizado: 2026-07-23 · F1 homolog = API + admin actions + UI legado/LTE · Prod = pendente · Nginx pretty URL = pendente ops*
