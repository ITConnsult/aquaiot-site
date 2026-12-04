# F5 — White label (dashboard + portal parceiro)

**Objectivo:** o parceiro/integrador apresenta a **cara da empresa dele** aos utilizadores finais — principalmente no **login + dashboard** dos condomínios/equipamentos que gere — e também no portal M2M. Logo, nome, cores; API e admin AquaIOT mantêm-se.

> **Correcção de produto (2026-07-23):** o white label **aplica-se ao dashboard** (`login.php` + `dashboard.php` / `dashboard_nivel.php`). O portal parceiro é superfície secundária (já coberta no F5.1 portal).

**Estado:**  
- F5.1 **portal** — implementado ✅  
- F5.1d **dashboard** — implementado ✅ (2026-07-23)

**Depende de:** F3 portal ✅ · vínculo `aq_parceiro_sistemas` ✅ · `aq_parceiro_branding` ✅  
**Relacionado:** `API-PARCEIROS-EQUIPAMENTOS.md`, `API-PARCEIROS-PENDENCIAS.md`  
**Criado:** 2026-07-23 · Actualizado: 2026-07-23 (escopo dashboard)

---

## 1. Problema actual

| Superfície | Hoje |
|------------|------|
| **`login.php` + `dashboard.php`** | Marca fixa AquaIOT — **alvo principal do WL** |
| Portal parceiro | F5.1: pode brandear via admin |
| Docs Swagger (`docs/`) | Topbar AquaIOT |
| API JSON | Sem campos de branding no payload de telemetria |

Hoje o cliente final do condomínio **sempre** vê AquaIOT, mesmo que o equipamento esteja vinculado a um parceiro revendedor. Isso bloqueia o modelo de marca branca comercial.

---

## 2. Objectivos e não-objectivos

### Objectivos (F5)

1. Parceiro (via admin AquaIOT) define **identidade visual** em `aq_parceiro_branding`.
2. **`login.php` + dashboard** dos sistemas vinculados a esse parceiro reflectem logo/nome/cores.
3. Portal parceiro (`portal-parceiro.php`) usa a mesma identidade (já feito no F5.1 portal).
4. Manter **Powered by AquaIOT** discreto (default on; off só com contrato).
5. Resolução estável: sistema → parceiro → branding (sem ambiguidade).

### Não-objectivos

| Item | Nota |
|------|------|
| Rebrand do **admin** AquaIOT | Continua AquaIOT |
| White label da **API** M2M | URLs/payloads AquaIOT |
| App mobile white label | Fora de escopo |
| Custom CSS livre pelo parceiro | Evitar (XSS / UI quebrada) |
| Domínio próprio | **F5.2** (DNS + TLS) |
| Um equipamento com **vários** parceiros WL activos | Regra: 1 branding efectivo (ver §5) |

---

## 3. Superfícies a brandear

### Prioridade 1 — Dashboard cliente (F5.1d) ✅

| Superfície | Elementos |
|------------|-----------|
| `login.php` | Logo, nome, cor primária, favicon, `<title>` (via `?p=slug` ou host F5.2) |
| `dashboard.php` | Nav logo/nome, CSS vars (`--cyan` → primária), título |
| `dashboard_nivel.php` | Idem (mesma marca) |
| Footer / crédito | “Powered by AquaIOT” quando activo |

### Já feito — Portal integrador (F5.1 portal) ✅

| Superfície | Elementos |
|------------|-----------|
| `portal-parceiro.php` | Login + app + powered-by |
| Admin secção White label | CRUD branding + upload |

### Depois

| Superfície | Fase |
|------------|------|
| Docs `?p=` | F5.1b |
| Domínio/host custom (login+dashboard+portal) | F5.2 |
| E-mail reset senha branded | F5.2+ |

---

## 4. Modelo de dados proposto

Nova tabela (preferível a espalhar colunas em `aq_parceiros`):

```sql
CREATE TABLE aq_parceiro_branding (
  parceiro_id          INT UNSIGNED NOT NULL,
  ativo                TINYINT(1) NOT NULL DEFAULT 0,
  nome_produto         VARCHAR(120) NULL COMMENT 'ex.: Integra Água API',
  logo_url             VARCHAR(512) NULL COMMENT 'URL https ou path /uploads/partners/...',
  logo_login_url       VARCHAR(512) NULL COMMENT 'opcional, logo maior no login',
  favicon_url          VARCHAR(512) NULL,
  cor_primaria         CHAR(7) NULL COMMENT '#0077B6',
  cor_secundaria       CHAR(7) NULL,
  cor_fundo            CHAR(7) NULL COMMENT 'opcional; se NULL usa tema default',
  cor_texto            CHAR(7) NULL,
  tema                 ENUM('dark','light','auto') NOT NULL DEFAULT 'dark',
  support_email        VARCHAR(160) NULL,
  support_url          VARCHAR(255) NULL,
  powered_by_aquaiot   TINYINT(1) NOT NULL DEFAULT 1,
  custom_domain        VARCHAR(255) NULL COMMENT 'F5.2',
  custom_domain_status ENUM('none','pending','active','error') NOT NULL DEFAULT 'none',
  atualizado_em        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  atualizado_por       INT UNSIGNED NULL COMMENT 'admin user id ou portal user id',
  PRIMARY KEY (parceiro_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

**Alternativa mínima:** colunas JSON `branding_json` em `aq_parceiros` — mais rápido, pior para índices/validação. **Recomendado: tabela dedicada.**

### Upload de logo

| Opção | Prós | Contras |
|-------|------|---------|
| A) Upload para `private`/`uploads/partners/{id}/` servido via PHP | Controlo, sem hotlink | Disco, auth no serve |
| B) URL externa HTTPS | Zero storage | Dependência do parceiro; quebra se tirar o ficheiro |
| C) Ambos (URL **ou** upload) | Flexível | Mais UI |

**MVP recomendado:** upload local (PNG/SVG/WebP, max 500 KB, max 800×200 px) + validação MIME; admin pode colar URL como fallback.

---

## 5. Resolução do branding em runtime

### 5.1 Dashboard / login cliente (F5.1d — a implementar)

```
login.php?p={slug}  →  branding público do slug (só visual)
         ↓ login (aq_clientes)
dashboard           →  sistema seleccionado / único
         ↓
aq_parceiro_sistemas (activo, sistema_codigo)
         ↓
aq_parceiro_branding (activo=1)  →  aplicar UI
         ↓ se nenhum / inactivo
default AquaIOT
```

Regras:

| Caso | Comportamento |
|------|----------------|
| Sistema com **1** parceiro WL activo | Usa esse branding |
| Sistema com **vários** parceiros WL | Preferir o mais antigo vínculo activo; log/admin aviso (evitar N parceiros WL no mesmo sistema) |
| Cliente com vários sistemas de parceiros diferentes | Branding segue o **sistema em contexto** (troca de sistema pode trocar marca) |
| Sem vínculo parceiro / WL off | AquaIOT |

Sessão cliente (proposta): guardar `aq_wl_parceiro_id` / snapshot leve ao seleccionar sistema, ou resolver em cada `me`/`dashboard` bootstrap via API `branding_for_sistema&codigo=`.

Endpoint proposto: `GET branding_public` já existe por slug; acrescentar  
`cliente_branding_sistema&sistema_codigo=` (auth sessão cliente) → `PartnerBranding::resolveForSistema($codigo)`.

### 5.2 Portal parceiro (já implementado)

```
?p=slug → branding público
pós-login → branding do parceiro da sessão (aqpsid)
```

**Importante:** endpoints públicos só devolvem campos visuais se `branding.ativo=1` — nunca keys nem dados de equipamentos.

---

## 6. Quem configura o quê

| Campo | Admin AquaIOT | Utilizador portal parceiro |
|-------|:-------------:|:--------------------------:|
| Activar white label | ✓ | ✗ (só se admin permitir flag) |
| Nome produto, cores, logo | ✓ | ✓ (se `branding.ativo` e permissão) |
| `powered_by_aquaiot` off | ✓ (contrato) | ✗ |
| Domínio custom | ✓ | pedir / ver status |
| Preview | ✓ | ✓ |

**MVP:** configuração **só no admin** (aba API Parceiros → secção Branding).  
**F5.1b:** self-service no portal (secção “Marca / aparência”).

---

## 7. Alterações por módulo

### 7.1 Backend

| Item | Descrição |
|------|-----------|
| SQL | `deploy/sql/api-parceiros-f5-branding.sql` |
| `PartnerBranding.php` | load by parceiro_id / slug / host; sanitize hex; defaults |
| `admin_parceiro_branding_get/salvar` | CRUD admin + upload |
| `parceiro_portal_branding_public` | GET público por slug |
| `parceiro_portal_me` | incluir `branding` |
| Upload action | `admin_parceiro_branding_upload` (multipart) |
| Validação | hex `#RRGGBB`; URLs https; mime image/* |

### 7.2 Portal UI ✅

CSS vars, nav logo, login branded, powered-by — feito.

### 7.3 Dashboard UI ✅ (F5.1d)

| Item | Estado |
|------|--------|
| `PartnerBranding::resolveForSistema` | ✅ |
| Action `cliente_branding` | ✅ |
| `login.php?p=` + `assets/js/aq-white-label.js` | ✅ |
| `dashboard.php` / `dashboard_nivel.php` | ✅ |
| Troca de sistema / visão geral (reset) | ✅ |
| Preview admin Dashboard | ✅ |

### 7.4 Admin UI ✅ (parcial)

Secção White label existe; falta botão **Pré-visualizar dashboard** (`login.php?p=`).

### 7.5 Docs (F5.1b)

`docs/index.html?p={slug}` — topbar WL opcional.

---

## 8. Requisitos não funcionais

| Tema | Requisito |
|------|-----------|
| Segurança | Sanitizar URLs; sem HTML livre; SVG upload com sanitização ou só PNG/WebP |
| Performance | Branding cacheável (header `Cache-Control` curto no endpoint público) |
| Acessibilidade | Contraste mínimo texto/botão (avisar no admin se contraste fraco) |
| LGPD | Logo é dado do parceiro; sem PII no endpoint público |
| Multi-tenant | Nunca misturar branding de parceiro A na sessão de B |
| Rollback | `ativo=0` volta imediatamente ao default AquaIOT |

---

## 9. Fases de implementação

### F5.1 portal — feito (2026-07-23)

- [x] SQL + lib + admin branding + portal `?p=`
- [ ] Smoke com logo real no piloto

### F5.1d — Dashboard white label ✅ (2026-07-23)

- [x] `PartnerBranding::resolveForSistema($codigo)`
- [x] Action `cliente_branding`
- [x] `login.php?p={slug}`
- [x] `dashboard.php` + `dashboard_nivel.php`
- [x] Admin: pré-visualizar dashboard
- [x] Regra multi-parceiro (vínculo mais antigo)
- [x] Doc admin actualizada

**Aceite:** activar WL + vincular sistema → login `?p=` e dashboard desse sistema mostram a marca; WL off ou sistema sem vínculo → AquaIOT.

### F5.1b — Self-service portal (1–2 dias)

- [ ] Secção “Aparência” no portal parceiro
- [ ] Docs `?p=`

### F5.2 — Domínio / host (1–2 semanas, ops)

- [ ] `custom_domain` → login + dashboard + portal no mesmo host
- [ ] DNS/TLS Hestia + resolução por `HTTP_HOST`

### Backlog

- [ ] E-mails branded · app · embed widget

---

## 10. Decisões

| # | Decisão | Sugestão adoptada | Dashboard |
|---|---------|-------------------|-----------|
| D1 | Quem edita | **Só admin** | idem |
| D2 | Storage logo | **Upload + URL** | reutiliza `aq_parceiro_branding` |
| D3 | Login branded | **`?p=slug` + pós-login** | `login.php?p=` + resolve por sistema |
| D4 | Docs WL | F5.1b | — |
| D5 | Powered by | **Configurável, default on** | footer dashboard |
| D6 | Tema | dark default + light | mapear vars do dashboard |
| D7 | Domínio | **F5.2** | cobre login+dashboard |
| **D8** | Superfície principal | ~~só portal~~ → **dashboard + login** | **confirmado produto 2026-07-23** |
| **D9** | N parceiros no mesmo sistema | 1 branding (vínculo mais antigo com WL activo) | a implementar |

---

## 11. Impacto comercial / produto

| Benefício | Nota |
|-----------|------|
| Parceiro **revende o dashboard** com a marca dele | Caso de uso principal |
| Portal M2M alinhado à mesma marca | Coerência B2B |
| AquaIOT continua visível | Powered by (salvo contrato full WL) |

**Escopo correcto:** white label = **dashboard do cliente final** (+ portal integrador). Não é só gestão de API keys.

---

## 12. Riscos

| Risco | Mitigação |
|-------|-----------|
| SVG malicioso | Aceitar só PNG/WebP no upload; SVG só via URL https externa com CSP img-src |
| Contraste ilegível | Validar pares de cor no save; preview obrigatório |
| Hotlink partido | Preferir upload local |
| Parceiro remove “AquaIOT” indevidamente | Flag `powered_by` só admin |
| Scope creep (dashboard WL) | Escopo fechado na secção 2 |

---

## 13. Estimativa

| Fase | Esforço |
|------|---------|
| F5.1 MVP | 3–5 dias-dev |
| F5.1b self-service | +1–2 dias |
| F5.2 domínio | +5–10 dias (dev + ops Hestia/DNS) |

---

## 14. Checklist — próximo passo (F5.1d dashboard)

1. D8/D9 confirmados (dashboard = alvo; 1 branding por sistema).  
2. Implementar `resolveForSistema` + action cliente.  
3. Adaptar `login.php`, `dashboard.php`, `dashboard_nivel.php`.  
4. Piloto: sistema vinculado + WL activo → validar UI.  
5. Actualizar `ADMIN-API-PARCEIROS.md`.  
6. Depois: F5.1b / F5.2.

---

## 15. Ligações

| Doc / ficheiro | Uso |
|----------------|-----|
| `API-PARCEIROS-EQUIPAMENTOS.md` | Spec F1–F5 |
| `API-PARCEIROS-PENDENCIAS.md` | Estado operacional |
| `ADMIN-API-PARCEIROS.md` | Ops admin branding |
| `login.php` / `dashboard.php` | **Alvo F5.1d** |
| `portal-parceiro.php` | WL portal ✅ |
| `lib/Partner/PartnerBranding.php` | Lib partilhada |

---

*Levantamento F5 · AquaIOT · Actualizado 2026-07-23 — WL aplica-se ao **dashboard**; portal F5.1 feito; F5.1d pendente*
