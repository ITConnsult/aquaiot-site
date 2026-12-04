# Piloto AdminLTE 4 — homologação (AquaIOT v2)

Documento de referência para o **template piloto AdminLTE 4** aplicado **somente na homologação**. Não substitui `admin.php` / `dashboard.php` em produção até cutover explícito.

**Última revisão:** 2026-06-01

---

## 1. Onde está (e onde não está)

| Ambiente | URL admin piloto | URL admin legado | Código |
|----------|------------------|------------------|--------|
| **Homolog** | `https://hmlg.aquaiot.com.br/public/aquaiot-v2/admin_lte.php` | `…/admin.php` | Clone Git isolado em `hmlg…/public_html/public/aquaiot-v2/` |
| **Produção** | ❌ não existe | `https://aquaiot.com.br/aquaiot-v2/admin.php` | `aquaiot.com.br/public_html/aquaiot-v2/` |

**Dashboard cliente (piloto homolog):**

| Página | Piloto LTE | Legado |
|--------|------------|--------|
| Painel completo | `dashboard_lte.php` | `dashboard.php` |
| Nível MCX/MDR | `dashboard_nivel_lte.php` (wrapper) | `dashboard_nivel.php` |
| Histórico | — | `historico.php` |

**Login homolog:** com `APP_ENV=homolog`, após autenticação o redirect usa LTE (`login.php` → `AQ_PILOT_LTE = true` → `admin_lte.php` / `dashboard_lte.php`).

**Banner laranja** no topo de `admin_lte.php` e `dashboard_lte.php`: *"PILOTO AdminLTE 4 · Homolog · não é o painel de produção"*.

---

## 2. Infra homolog (isolada)

Desde maio/2026 o homolog **não é symlink para produção**:

- **App:** clone Git próprio em `…/hmlg…/public_html/public/aquaiot-v2/.git` (branch `develop`)
- **BD:** `itconn13_aquaiot_hmlg` (credenciais em `hmlg…/public_html/private/.env`)
- **`APP_ENV=homolog`** no `.env` de homolog

Ver fluxo Git: **`deploy/README.md`** e **`deploy/concluido/PRODUCAO-NGINX-GIT.md`**.

---

## 3. Stack do piloto

| Camada | Versão / origem |
|--------|-----------------|
| **AdminLTE** | 4.0.0 — CDN jsDelivr (`admin-lte@4.0.0/dist/css/adminlte.min.css` + JS) |
| **Bootstrap** | 5.3.3 (via AdminLTE) |
| **Bootstrap Icons** | 1.11.3 |
| **Tokens AquaIOT** | `assets/css/aquaiot-base.css` |
| **Conteúdo legado** | `assets/css/admin-panel.css` (reconciliação shell × abas) |
| **GridStack / Chart / QR** | `assets/vendor/*` (self-host) |

Ordem CSS intencional: **AdminLTE → aquaiot-base → admin-panel** (conteúdo vence conflitos).

---

## 4. Ficheiros principais

### Admin piloto

| Ficheiro | Função |
|----------|--------|
| `admin_lte.php` | Shell monolítico (~3,3k linhas): sidebar AdminLTE, todas as secções, CSS inline de reconciliação, helpers `api`/`post`/`toast` |
| `includes/admin_lte_partials/sec_*.php` | Secções extraídas: visão geral, WhatsApp, orçamento, Instagram |
| `includes/admin_lte_partials/modals_*.php` | Modais: config, rede, WhatsApp, orçamento, sistema |
| `assets/js/admin-lte-*.js` | Um módulo JS nativo LTE por domínio (15 ficheiros) |
| `_lte_preview.html` | Preview estático inicial (referência visual; não usar em prod) |

### Dashboard cliente piloto

| Ficheiro | Função |
|----------|--------|
| `dashboard_lte.php` | Shell AdminLTE + toolbar sistema |
| `includes/dashboard_lte_body.php` | Corpo (paridade IDs com `dashboard.php`) |
| `includes/dashboard_lte_hydro_visual.php` | Torre / reservatórios v3 |
| `includes/dashboard_lte_scripts.php` | Scripts (reutiliza lógica legada onde possível) |
| `assets/css/dashboard-lte.css`, `dashboard-lte-hydro.css` | Estilos piloto |
| `assets/js/dashboard-lte-*.js` | Visual tanques / canvas |

### Legado (referência de paridade)

| Ficheiro | Notas |
|----------|--------|
| `admin.php` + `includes/admin_tabs/tab_*.php` | Painel actual em prod |
| `assets/js/admin-main.js` | JS legado admin |
| `deploy/pendente/ADMIN-PAINEL-PLANO.md` | Plano do shell **custom** (encerrado) — **não** é AdminLTE |

---

## 5. Estado das abas admin (`admin_lte.php`)

Todas as entradas do menu têm **`ready=true`** (implementadas no piloto). Ícone de cadeado no menu só aparece se `ready=false`.

| Grupo | Aba | JS LTE | Partial / inline |
|-------|-----|--------|------------------|
| Principal | Visão Geral | `admin-lte-visaogeral.js` | `sec_visaogeral.php` |
| Administração | Clientes | `admin-lte-clientes.js` | inline |
| | Administradores | `admin-lte-admins.js` | inline |
| | Contratos | `admin-lte-contratos.js` | inline |
| | Chamados | `admin-lte-chamados.js` | inline |
| | WhatsApp Inbox | `admin-lte-whatsapp.js` + `admin-whatsapp-inbox.js` | `sec_whatsapp.php` |
| | Financeiro | `admin-lte-fin.js` | inline |
| | Orçamento | `admin-lte-orc.js` | `sec_orcamento.php` |
| | Instagram | `admin-lte-instagram.js` + `admin-instagram.js` | `sec_instagram.php` |
| Monitron | Sistemas | `admin-lte-sistemas.js` | inline |
| | Configuração | `admin-lte-config.js` | inline + `modals_config.php` |
| | Manutenção | `admin-lte-manutencao.js` | inline |
| | Histórico | `admin-lte-historico.js` | inline |
| | Rede | `admin-lte-rede.js` + `admin-rede.js` | inline + `modals_rede.php` |
| Sistema | Planos / Perfis / Auditoria / Segurança | `admin-lte-sistema.js` | inline + `modals_sistema.php` |

### Lacunas vs `admin.php` (produção)

| Funcionalidade | Legado prod | Piloto LTE homolog |
|----------------|-------------|-------------------|
| **Blog landing (IA)** | `tab_blog.php` + `admin-blog.js` | ✅ **Migrado** (`sec_blog.php` + `admin-blog.js`) |
| **Portal vendedor** | `vendedor.php` | ❌ Não migrado |
| ACL painel limitado (só WhatsApp/IG/Blog) | `AdminPainelAcl.php` | ✅ Menu LTE filtrado + API `blog_post_*` |

---

## 6. Verificação rápida (homolog)

1. Login → deve ir para `admin_lte.php` (admin) ou `dashboard_lte.php` (cliente).
2. Abrir **cada aba** do menu — sem erro na consola; dados carregam (API `me` + CSRF).
3. Testar fluxos críticos: cliente CRUD, condomínio/contrato, chamado, WA inbox, orçamento, IG post, sistema MCX sync.
4. **Visão geral:** GridStack arrasta/redimensiona; cards persistem layout.
5. **Dashboard LTE:** trocar sistema, secções Medição/Diagrama/Eventos, push PWA.
6. Comparar com `admin.php` / `dashboard.php` na mesma conta — paridade funcional.

Bump cache após alterar assets:

- Admin: `AQV2_ADMIN_ASSETS_VER` em `includes/asset_version.php`
- Dashboard: `AQV2_DASHBOARD_ASSETS_VER`

---

## 7. Próximas etapas (roadmap)

### Fase A — Consolidar homolog (1–2 semanas) · **em curso**

- [x] **QA sistemático** de todas as abas — smoke automático `tests/AdminLteTabsSmoke.php` (**111 OK**, 2026-06-11); ver **`deploy/pendente/QA-ADMINLTE-HOMOLOG.md`**
- [x] **Migrar aba Blog** para LTE (`sec_blog.php`, `admin-blog.js`)
- [x] Validar **AdminPainelAcl** (admin só WhatsApp/IG/Blog) no shell LTE
- [ ] Regressão **Instagram / Orçamento / WA** (módulos com partial + JS legado)
- [x] **Dashboard LTE:** corrigir visão geral / seleção de sistemas (`dashboard_lte_scripts.php`)

### Fase B — Hardening técnico (1 semana)

- [ ] **Self-host AdminLTE** em `assets/vendor/adminlte/` (eliminar dependência jsDelivr em prod)
- [ ] Extrair CSS inline de `admin_lte.php` → `assets/css/admin-lte-shell.css`
- [ ] Extrair secções inline restantes → `includes/admin_lte_partials/sec_*.php` (reduzir monólito)
- [ ] Unificar helpers JS (`api`, `post`, `toast`) num `admin-lte-core.js` partilhado
- [ ] Smoke script: `deploy/scripts/smoke-admin-lte.sh` (estrutura + API init por aba — **implementado**; falta login HTTP + browser)

### Fase C — Superfícies cliente (1–2 semanas)

- [ ] **`historico.php`** com shell LTE (ou link consistente desde `dashboard_lte`)
- [ ] **`dashboard_nivel_lte`:** shell AdminLTE completo (hoje só wrapper + banner)
- [ ] **`vendedor.php`:** decisão — migrar ou manter legado até cutover admin
- [ ] Links cruzados legado ↔ LTE apenas em homolog (já parcialmente em `dashboard_nivel.php`)

### Fase D — Cutover homolog → produção (1 semana)

- [ ] Merge **`develop`** homolog → produção (repo `aquaiot-v2/`)
- [ ] Flag **`APP_USE_ADMIN_LTE=1`** no `.env` (substituir lógica `APP_ENV !== production` em `login.php`)
- [ ] **Produção:** manter `admin.php` como fallback 30 dias; redirect opcional admin → admin_lte
- [ ] Bump major `AQV2_ADMIN_ASSETS_VER`; teste fumo pós-deploy
- [ ] Atualizar **`deploy/CHECKLIST-MELHORIAS.md`** secção artefactos

### Fase E — Limpeza pós-cutover (backlog)

- [ ] Renomear: `admin_lte.php` → `admin.php`, arquivar legado `admin-legacy.php`
- [ ] Remover `_lte_preview.html` e banners piloto
- [ ] Documento → **`deploy/concluido/ADMINLTE4-CUTOVER.md`**
- [ ] Revisar **`ADMIN-PAINEL-PLANO.md`** (marcar superseded by AdminLTE)

---

## 8. Riscos conhecidos

| Risco | Mitigação |
|-------|-----------|
| `admin_lte.php` monolítico | Fase B — partials + CSS externo |
| Conflito AdminLTE × `admin-panel.css` | Manter ordem de CSS; testar cada aba nova |
| CDN AdminLTE offline | Self-host (Fase B) |
| Prod à frente do homolog (ex.: Blog) | Migrar Blog no LTE antes do cutover |
| Dois painéis em paralelo | Banner + flag env; cutover único |

---

## 9. Referências cruzadas

| Documento | Relação |
|-----------|---------|
| `deploy/REFERENCIA-PROJETO.md` | Índice mestre — secção painel AdminLTE |
| `deploy/pendente/ADMIN-PAINEL-PLANO.md` | Shell custom legado (não AdminLTE) |
| `deploy/pendente/DASHBOARD-MELHORIAS.md` | Dashboards **legados** (`dashboard.php`) |
| `deploy/README.md` | URLs homolog/prod, Git dois repos |
| `deploy/concluido/CODE-REVIEW-API.md` | Novas actions / CSRF |

---

*Status: **pendente** (piloto homolog activo; cutover produção não iniciado)*
