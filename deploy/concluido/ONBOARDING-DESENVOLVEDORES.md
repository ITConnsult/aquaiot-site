# Onboarding técnico — AquaIOT v2

Documento para **novos desenvolvedores**: onde está o código, como fluim os dados, módulos principais e decisões de arquitectura. Complementa **`deploy/README.md`** (deploy / dois repositórios) e **`deploy/pendente/PLANO-ACAO-ARQUITETURA.md`** (dívida técnica e fases).

---

## 1. O que é o produto (contexto)

AquaIOT v2 é uma aplicação **PHP** servida sob o path **`/aquaiot-v2/`** (homolog: frequentemente `…/public/aquaiot-v2/`). Oferece:

- **Dashboard** ao cliente final (níveis, consumo, alertas visuais, PWA opcional).
- **Painel admin** (condomínios, sistemas, permissões, financeiro, orçamentos, alertas configuráveis, etc.).
- **API JSON** centralizada em **`api/index.php?action=…`**.

Dados residem em **MySQL**. Telemetria e comandos passam por integrações **HTTP** (ex.: Monitron) e, noutros fluxos, **MQTT** / colectores (ver `deploy/concluido/SUPERVISOR-MQTT.md`).

---

## 2. Estrutura de repositórios e pastas

| Local | Conteúdo | Git |
|--------|-----------|-----|
| Raiz `hmlg.aquaiot.com.br/` | Landing, `public_html/`, pasta **`deploy/`** (documentação operacional) | `.git` na raiz, branch típica `develop` |
| `public_html/public/aquaiot-v2/` | Código PHP/JS/CSS da app v2 | **Repositório separado** `aquaiot-v2/.git` (ver `deploy/concluido/GIT-LIMPEZA.md` e `deploy/README.md`) |

Dentro do **aquaiot-v2** (app):

| Caminho | Função |
|---------|--------|
| `config.php` | Carrega `.env`, constantes (`DB_*`, `MONITRON_*`, `APP_URL`, VAPID, Asaas, etc.), `db()`, helpers partilhados (`audit_log`, Monitron, Claude, …). |
| `api/index.php` | Entrada única da API: sessão, CORS, CSRF, `action_map`, despacho para `api/actions/{ficheiro}.php`. |
| `api/action_map.php` | Mapa `action` → ficheiro (evita rotas órfãs). |
| `api/actions/*.php` | Um ficheiro por domínio (`client.php`, `auth.php`, `admin_config.php`, `financeiro.php`, …). |
| `includes/` | Páginas PHP partilhadas (`admin_tabs/`, modais, `dashboard_page_shell.php`). |
| `assets/js/` | JS do admin e dashboards (`admin-main.js`, `admin-financeiro.js`, `dashboard-inline.js`). |
| `lib/` | Bibliotecas (`PushNotification.php`, `CircuitBreaker.php`, `AsaasClient.php`, …). |
| `cron_*.php` | Scripts CLI (ex.: `cron_alertas.php`) — **não** expostos na web. |
| `manifest.json`, `sw.js` | PWA e service worker. |

---

## 3. Fluxo de dados típico (pedido HTTP)

1. O browser carrega uma página (`dashboard.php`, `admin.php`, …) que inclui `config.php` / shell e scripts.
2. O JavaScript chama **`/aquaiot-v2/api/?action=NOME`** (GET ou POST JSON). O cookie de sessão (`aqsid`) identifica o utilizador.
3. **`api/index.php`** resolve `action` via **`action_map.php`**, faz `require` do ficheiro de acções correspondente.
4. A acção chama helpers **`session_cliente()`**, **`require_admin()`**, **`require_perm($user, $codigo, 'acao')`**, **`require_plano($codigo, 'feature')`**, **`require_not_demo()`**, conforme o caso.
5. Leitura/escrita em **MySQL** via `db()` (PDO). Chamadas externas (Monitron, Asaas, Anthropic) usam funções em `config.php` ou `lib/*`.
6. Resposta **`json_out([...])`** — JSON uniforme; erros com códigos HTTP explícitos (401, 403, 422, …).

**Observável:** `lib/ApiObservability.php` e cabeçalhos / logs descritos em `deploy/concluido/REQUEST-ID-CORRELATION.md`.

---

## 4. Autenticação, autorização e planos

- **Sessão PHP** (`session_start`, cookie seguro). Admin: `$_SESSION['aq_admin']`. Demo: `aq_demo` — mutações bloqueadas onde existe `require_not_demo()`.
- **Permissões por sistema:** tabelas `aq_permissoes`, `aq_perfis`, `aq_perfis_acoes`. A função **`require_perm`** valida se o cliente tem a `action` naquele `sistema_codigo`.
- **Planos SaaS:** `require_plano($codigo, 'slug')` — features por condomínio/plano (ex.: `push`, `faturas`, `ia_analise`). Admin costuma contornar verificações de plano.
- **CSRF:** token na sessão; POST mutáveis exigem cabeçalho (ver `deploy/concluido/CODE-REVIEW-API.md`). Lista de excepções públicas: `deploy/concluido/D2-ENDPOINTS-PUBLICOS.md`.

---

## 5. Módulos principais (API / UI)

| Domínio | Ficheiros / acções | Notas |
|---------|-------------------|--------|
| **Cliente / dashboard** | `api/actions/client.php` — `status`, `consumo`, `alertas_get`, `nivel`, … | Hardware Monitron vs `mcx30`/`mdr` ramifica queries (`mcx_leituras`). |
| **Autenticação** | `api/actions/auth.php` — `login`, `logout`, `me`, reset password | Rate limit em login. |
| **Admin — sistemas / clientes** | `admin_sistemas.php`, `admin_clientes.php`, … | Monitron sync, permissões. |
| **Admin — config / alertas** | `admin_config.php` — `admin_alertas_*`, backups, IO | Thresholds persistidos em `aq_alertas`. |
| **Financeiro** | `financeiro.php` — `fin_*` | `require_admin()` no módulo; ver `deploy/pendente/ORCAMENTO-FINANCEIRO-MELHORIAS.md`. |
| **Orçamento** | `orcamento.php` — `orc_*`, aprovação pública | Vendedor vs admin; token público; push em aprovação. |
| **Faturas + IA** | `faturas.php` | `require_perm`, plano, `claude_*`, rate limit em análise. |
| **Push** | `push.php` | Subscrições Web Push + `lib/PushNotification.php` (VAPID, minishlink/web-push). |
| **Chamados** | `chamados.php` | Push para admins/cliente. |

Mapa completo de nomes de `action`: **`api/action_map.php`**.

---

## 6. Integrações externas

| Sistema | Uso típico | Config |
|---------|------------|--------|
| **Monitron** | Status, histórico, config de sistemas | `MONITRON_*` em `.env`; token cacheado (`monitron_token()` em `config.php`). |
| **Anthropic (Claude)** | Faturas, análises | `CLAUDE_API_KEY`. |
| **Asaas** | Cobranças opcionais no financeiro | `ASAAS_*`; ver `deploy/README.md` e SQL gateway em `deploy/sql/`. |
| **Web Push** | Alertas e eventos (cron, orçamento, chamados) | `VAPID_*`; tabela `aq_push_subscriptions`. |

Inventário HTTP e timeouts: **`deploy/concluido/HTTP-EXTERNAL-INVENTORY.md`**. Circuit breaker Monitron: **`lib/CircuitBreaker.php`**.

---

## 7. Crons e tarefas em background

- **`cron_alertas.php`**: motor principal de alertas (níveis, vazamentos, WAN, bomba, dados parados, …), cooldown, `aq_alertas_disparados`, push. Lock de ficheiro (`flock`) — ver comentário no topo do ficheiro e **B2.1** no plano.
- Outros `cron_*.php` / colectores: ver `deploy/concluido/SUPERVISOR-MQTT.md` e grep na raiz v2.

Sem cron a correr em produção/homolog, várias funcionalidades **não disparam** (alertas push de monitorização).

---

## 8. PWA e notificações (resumo)

- **Instalável:** `manifest.json` + meta tags em `includes/dashboard_page_shell.php` + evento `beforeinstallprompt` em `dashboard-inline.js`.
- **Service worker:** `sw.js` — cache de alguns estáticos; **não** cacheia `/api/`; trata `push` e `notificationclick`.
- **Subscrição push:** no dashboard painel, botão 🔔 chama `togglePush()` → `push_subscribe` com `subscription` JSON e `sistema_codigo` do selector.

Backlog e riscos (SW renewal, VAPID, manifest): **`deploy/pendente/BACKLOG-ALERTAS-PWA.md`**.

---

## 9. Decisões arquitecturais (ADR resumido)

1. **Monólito PHP com router por `?action=`** — Fronteira explícita via `action_map.php`; novas rotas **devem** ser registadas lá (`deploy/concluido/CODE-REVIEW-API.md`).
2. **API e páginas no mesmo runtime PHP** — Partilham `config.php` e sessão; cuidado com duplicação de regras entre PHP embutido em páginas e acções JSON.
3. **MySQL como fonte de verdade OLTP** — Rate limits e alguns estados em `aq_config`; evitar crescimento descontrolado de chaves `rl_*` (métricas em `deploy/pendente/B3-AQ-CONFIG-METRICS.md`).
4. **Dois docroots / dois Git** — Risco operacional mitigado por documentação (`deploy/README.md`, `deploy/concluido/GIT-LIMPEZA.md`); URL canónica **A3.2**.
5. **Sessão sticky vs Redis** — Multi-nó documentado em `deploy/pendente/D1-SESSAO-MULTI-NO.md`; até lá, assumir um nó ou sticky session.
6. **Segurança incremental** — CORS com lista fechada; CSP em homolog (`D2-CSP-STAGING.md`); endpoints públicos inventariados (`D2-ENDPOINTS-PUBLICOS.md`).

---

## 10. Testes e qualidade

- **Smoke / contrato PHP:** `tests/ApiContractSmoke.php` + `deploy/scripts/smoke-api.sh` (ver `README.md` secção D1.1/E1).
- **PHP lint:** `php -l` nos ficheiros alterados antes de commit.

---

## 11. Onde ir a seguir

| Necessidade | Documento |
|-------------|-----------|
| Deploy checklist | `deploy/CHECKLIST-MELHORIAS.md` |
| Plano de escala e fases | `deploy/pendente/PLANO-ACAO-ARQUITETURA.md` |
| Review de nova `action` | `deploy/concluido/CODE-REVIEW-API.md` |
| Financeiro / orçamentos | `deploy/pendente/ORCAMENTO-FINANCEIRO-MELHORIAS.md` |
| Alertas / PWA backlog | `deploy/pendente/BACKLOG-ALERTAS-PWA.md` |
| Health e monitorização | `deploy/concluido/MONITOR-HEALTH.md` |

---

*Documento de onboarding; actualizar quando a estrutura de pastas ou o contrato da API mudar significativamente. Última revisão: 2026-04-10.*
