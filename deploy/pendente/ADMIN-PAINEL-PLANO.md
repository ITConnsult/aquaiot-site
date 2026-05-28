# Plano de ação — Painel administrativo (`aquaiot-v2`)

Documento **separado** do `PLANO-ACAO-ARQUITETURA.md`, focado no admin (`admin.php`, includes, `admin-main.js`, CSS, APIs `admin_*`).

---

## Estado do plano — **encerrado (âmbito definido)**

| Âmbito | Situação |
|--------|----------|
| Fases **A**, **B**, **C** (C1+C2), **D** (D1+D2) no código homolog | **Concluídas** |
| **C3** (bundler / ES modules em `admin-main.js`) | **Fora deste plano** — backlog; PR dedicado quando a equipa priorizar |
| **Drawer mobile** (menu hambúrguer na sidebar) | **Fora deste plano** — backlog opcional |
| Deploy **produção** | Ficheiros A–D sincronizados por cópia em 2026-04-11; alinhar **Git** com `git pull origin develop` quando o working tree de produção estiver limpo (ver secção Git) |

Política geral: alterações relevantes continuam a ser validadas em **homolog** antes de produção; o fluxo Git abaixo substitui o push direto para o clone de produção.

---

## Estado alvo (atingido no âmbito A–D)

- UX consistente (breadcrumb, papel do utilizador, mobile com media queries).
- Estados de carregamento e vazio uniformes nas tabelas principais.
- Foco de teclado (`:focus-visible`) e tipografia ajustada; `prefers-contrast: more`.
- Partials PHP por aba; Chart.js e qrcode servidos em `assets/vendor/`.
- API: `require_admin()` por módulo só-admin + `rl_check` em exclusões / restauração sensíveis.

---

## Fase A — Correções rápidas

| ID | Item | Estado |
|----|------|--------|
| A1 | `TAB_LABELS` completo em `admin-main.js` | Feito |
| A2 | Papel na sidebar a partir de `api('me')` | Feito |
| A3 | Media queries em `admin-panel.css` | Feito |
| A4 | Banner token Monitron: ícone SVG (sem emoji) | Feito |

---

## Fase B — Visual e produto

| ID | Item | Estado |
|----|------|--------|
| B1 | Tokens `--admin-space-*`, `--admin-focus-ring`; `:focus-visible` | Feito |
| B2 | `panelLoadingHtml` / `panelEmptyHtml` / loading inicial nas tabelas | Feito |
| B3 | Tipografia (títulos, tabelas, `.user-name`) | Feito |
| B4 | `prefers-contrast: more` | Feito |
| — | Drawer mobile + botão menu | **Backlog** (não incluído neste plano) |

---

## Fase C — Arquitetura

| ID | Item | Estado |
|----|------|--------|
| C1 | Partials: `includes/admin_content_tabs.php` + `includes/admin_tabs/*.php` | Feito |
| C2 | Self-host: `assets/vendor/chart.umd.min.js`, `assets/vendor/qrcode.min.js`; `admin.php` | Feito |
| C3 | Modularizar `admin-main.js` (Vite/Rollup / ESM) | **Backlog** |

---

## Fase D — Segurança

| ID | Item | Estado |
|----|------|--------|
| D1 | Guard em `api/index.php` (`$API_ADMIN_ONLY_FILES` + `require_admin`) | Feito |
| D2 | `rl_check` nas ações destrutivas listadas no código | Feito |

*Extensão futura (backlog):* rever outras ações `admin_*` POST sensíveis para `rl_check` ou auditoria cruzada, conforme risco.

---

## Onde verificar no código

**Homolog (base):** `…/public_html/public/aquaiot-v2/`

| O quê | Local |
|--------|--------|
| Partials das abas | `includes/admin_tabs/` |
| Orquestrador | `includes/admin_content_tabs.php` |
| Chart + QR | `assets/vendor/chart.umd.min.js`, `assets/vendor/qrcode.min.js` |
| Versões | `includes/asset_version.php` — `AQV2_ADMIN_ASSETS_VER` **5**, `AQV2_VENDOR_VER` **1** |
| Guard API | `api/index.php` |
| Rate limit | `api/actions/admin_clientes.php`, `admin_config.php`, `admin_contratos.php`, `admin_sistemas.php` |

**Browser:** `admin-main.js?v=5`, `admin-panel.css?v=5`, vendors `?v=1`; testar abas, QR de bomba, foco por teclado.

---

## Histórico de artefactos principais

**A + B:** `admin-main.js`, `admin_sidebar_topbar.php`, `admin_content_tabs.php` (antes da divisão), `admin-panel.css`, `asset_version.php`.

**C + D:** partials `admin_tabs/`, `admin.php`, `assets/vendor/*`, `api/index.php`, actions admin citadas, `asset_version.php`.

**Documentação / Git:** este ficheiro; bare `mirrors/aquaiot-v2.git`; `.gitignore` `mirrors/` na raiz homolog.

---

## Git — homolog ↔ produção (`aquaiot-v2`)

**Problema resolvido:** `origin` apontava para o clone de **produção** com `develop` checked out; o Git recusava o push (`denyCurrentBranch`) e, com `updateInstead`, ainda falhava se o working tree de produção tivesse alterações locais.

**Solução:** repositório **bare** partilhado (sem working tree):

| Repositório | Caminho / remote `origin` |
|-------------|---------------------------|
| Bare | `/home/itconn13/web/hmlg.aquaiot.com.br/mirrors/aquaiot-v2.git` |
| Homolog (`aquaiot-v2`) | `origin` → bare → `git push origin develop` |
| Produção (`aquaiot-v2`) | `origin` → mesmo bare → `git pull origin develop` (árvore limpa ou após `stash`) |

O diretório `mirrors/` está no `.gitignore` da **raiz** do repo homolog.

**Novo clone homolog:** `git remote add origin /home/itconn13/web/hmlg.aquaiot.com.br/mirrors/aquaiot-v2.git` (ajustar caminho se o servidor mudar).

---

*Plano **ADMIN-PAINEL** encerrado em 2026-04-11 para o âmbito A–D + Git bare; itens **Backlog** (C3, drawer) ficam fora deste documento até nova iteração.*
