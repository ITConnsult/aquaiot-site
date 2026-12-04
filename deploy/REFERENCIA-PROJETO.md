# AquaIOT — referência do repositório (base para ajustes)

Documento **mestre** para orientar alterações em landing, app v2, deploy e operações. O índice operacional de deploy continua em **`deploy/README.md`**; aqui está o mapa mental consolidado e os caminhos mais usados.

**Última revisão:** 2026-05-12 (landing modular, app v2, proposta comercial MVP, estudo OpenClaw).

---

## 1. O que é este repositório

| Camada | Função |
|--------|--------|
| **`public_html/`** | Site público: landing (`index.php`), `config.php`, includes da landing, assets, blog em `public/`, formulário de contacto, stubs. |
| **`public_html/aquaiot-v2/`** | Aplicação AquaIOT v2: login, dashboard de cliente, **painel admin**, **API JSON** (`api/`), crons, libs partilhadas. |
| **`deploy/`** | SQL de migração, scripts, checklists na raiz; documentação em **`deploy/concluido/`** (entregue) e **`deploy/pendente/`** (plano/backlog). |
| **`package.json` (raiz)** | Build da landing: Tailwind + esbuild (`npm run build` / `build:css` / `build:js`). |
| **`aquaiot-overview.md` (raiz)** | Referência técnica centralizada (ambientes, API, BD, deploy); manter alinhado a `deploy/README.md` e `deploy/REFERENCIA-PROJETO.md`. |

Modelo **dois repositórios Git** (raiz vs `aquaiot-v2/`) — ver secção 2 em **`deploy/README.md`**.

**Caminho da app v2 no disco:** pode ser `public_html/aquaiot-v2/` (clone típico) ou `public_html/public/aquaiot-v2/` (alguns docroots Nginx). O código e a documentação técnica são os mesmos; só muda o prefixo no URL (`…/public/aquaiot-v2/` vs `…/aquaiot-v2/`).

---

## 2. Árvore de pastas (essencial)

```
.
├── deploy/
│   ├── README.md              # Índice deploy + links
│   ├── REFERENCIA-PROJETO.md
│   ├── CHECKLIST-MELHORIAS.md
│   ├── run_*_migration.php    # Runners pontuais (manter na raiz)
│   ├── concluido/             # Docs de entregas / runbooks (ver README dentro)
│   ├── pendente/              # Planos, backlog, melhorias por fechar
│   ├── sql/
│   ├── scripts/
│   └── logrotate.d/
├── package.json               # Build landing (CSS/JS)
├── public_html/
│   ├── index.php              # Landing principal (<head> + includes)
│   ├── config.php             # Constantes da landing (STATS, PLANS, FAQ, etc.)
│   ├── includes/
│   │   ├── helpers.php        # landing_js_href, wa_link, render_logo, …
│   │   └── landing_*.php      # Secções da página (nav+hero até scripts)
│   ├── js/landing.js          # Fonte JS da landing
│   ├── assets/css/            # Tailwind input/output
│   ├── contact/send.php       # POST do formulário de contacto
│   ├── public/                # Docroot “public/” (blog, assets copiados)
│   └── aquaiot-v2/            # App v2 (sub-repositório típico)
│       ├── admin.php          # Shell do painel admin
│       ├── dashboard.php      # Cliente / visão geral
│       ├── login.php
│       ├── api/
│       │   ├── index.php      # Front controller: action, CSRF, sessão
│       │   ├── action_map.php # Agrega action_groups/*.php → mapa único
│       │   ├── action_groups/ # 00-core, 10-admin, 20-ops, 30-business, …
│       │   ├── actions/       # Um ficheiro por action (ex.: auth.php)
│       │   └── health.php
│       ├── includes/          # Partials admin (modals, tabs, sidebar)
│       ├── assets/            # admin-main.js, admin-panel.css, …
│       ├── lib/               # Domínio (WhatsApp, Monitron, DB, …)
│       ├── cron_alertas.php   # Exemplo de job pesado
│       ├── private/.env       # **Não versionar** — credenciais (caminho típico no servidor)
│       └── docs/              # Notas técnicas pontuais (ex.: alertas)
```

---

## 3. Landing (marketing)

| Ficheiro | Papel |
|----------|--------|
| `public_html/index.php` | HTML base, SEO, GTM/GA4, `<main>` e **includes** em ordem. |
| `public_html/config.php` | Dados serializados (`STATS`, `PLANS`, `FEATURES`, `FAQ_ITEMS`, …). |
| `public_html/includes/landing_*.php` | Blocos de conteúdo (hero, planos, FAQ, footer, …). |
| `public_html/includes/helpers.php` | Helpers da landing + cache-bust do JS. |
| `public_html/js/landing.js` | Interacções (FAQ, formulário, scroll, cookies). |

**Build:** na raiz do repo, `npm run build` (ver `package.json`). Saída minificada e cópia para `public_html/public/js/` quando aplicável.

**Backup pontual da landing:** `deploy/concluido/backup-landing-2026-04-20/` e `deploy/concluido/backup-landing-2026-04-20.tar.gz`.

---

## 4. API v2 (`?action=`)

1. Pedido chega a `public_html/aquaiot-v2/api/index.php`.
2. `action_map.php` carrega **todos** os `api/action_groups/*.php` e constrói `action → ficheiro` sem duplicados.
3. O ficheiro em `api/actions/{nome}.php` trata a action (ex.: `auth.php` com várias branches por `$action`).

**Ficheiros de entrada importantes**

- `api/index.php` — CSRF, lista pública de POST, sessão, rate limit, encaminhamento.
- `api/action_groups/00-core.php` — `login`, `me`, `health`, …
- `api/action_groups/10-admin.php` — operações administrativas.
- `api/action_groups/20-ops.php` — manutenções, rede, **WhatsApp Inbox** (`wa_inbox_*`, `wa_zapi_webhook`).

**Segurança:** novas actions devem seguir **`deploy/concluido/CODE-REVIEW-API.md`**. Endpoints públicos: **`deploy/concluido/D2-ENDPOINTS-PUBLICOS.md`**.

---

## 5. Painel admin (UI)

- **Shell:** `admin.php` + includes globais.
- **Conteúdo por abas:** `includes/admin_content_tabs.php` inclui `includes/admin_tabs/tab_*.php`.
- **JS/CSS:** `assets/js/admin-main.js`, `assets/css/admin-panel.css`; versões em `includes/asset_version.php` (`AQV2_ADMIN_ASSETS_VER`, etc.).
- **Modais:** `includes/admin_modals.php`.
- **ACL painel limitado (só WhatsApp):** `lib/AdminPainelAcl.php` + coluna `admin_painel_tabs` (SQL em `deploy/sql/admin-painel-tabs.sql`).

**Piloto AdminLTE 4 (somente homolog):** shell paralelo `admin_lte.php` + dashboards `dashboard_lte.php` — ver **`deploy/pendente/ADMINLTE4-PILOTO-HOMOLOG.md`**. Produção continua em `admin.php` até cutover.

Guia de produto/admin extra (legado): **`deploy/pendente/ADMIN-PAINEL-PLANO.md`**.

---

## 6. WhatsApp Inbox (Z-API)

- **Lógica e endpoints:** `api/actions/whatsapp_inbox.php`.
- **SQL base:** `deploy/sql/wa-inbox-zapi.sql` (tabelas `wa_*`).
- **Vínculo condomínio na conversa:** `deploy/sql/wa-inbox-conversa-vinculo.sql`.
- **Regras automáticas:** persistência em `aq_config` (`wa_inbox_regras_v1`); UI na aba WhatsApp; guia **`deploy/concluido/ZAPI-INBOX-MVP.md`** e operação **`deploy/concluido/ZAPI-INBOX-GUIA-USUARIO.md`**.

---

## 6.1 Orçamentos e proposta comercial (MVP)

- **API:** `api/actions/orcamento.php`, `api/actions/proposta_comercial.php` (grupo `action_groups/30-business.php`).
- **Domínio:** `lib/PropostaComercial/` (`PropostaService`, `PropostaNarrativaBuilder`, `proposta_schema.php`).
- **Páginas públicas:** `proposta.php?t=`, `orcamento.php?t=`; endpoints públicos CSRF: `prop_aprovacao_get`, `prop_aprovar`, `prop_registrar_pdf` (assembleia + PDF).
- **Admin:** aba Orçamentos — `includes/admin_tabs/tab_orcamento.php`, JS `assets/js/admin-financeiro.js` (composição, textos da proposta, tooltips `data-tip`, datas **DD-MM-AAAA**).
- **SQL:** `deploy/sql/proposta-comercial.sql` + patches em `deploy/sql/patches/`; runner `deploy/run_proposta_comercial_migration.php`.
- **Especificação e checklist:** **`deploy/pendente/PROPOSTA-COMERCIAL-IA.md`**.
- **Agentes externos (estudo):** **`deploy/pendente/OPENCLAW-INTEGRACAO.md`** — não substitui a API PHP.

---

## 7. Base de dados e migrações

Pasta **`deploy/sql/`** — ficheiros `.sql` por feature (executar no MySQL conforme ordem/documentação de cada um).

Exemplos frequentes:

- `admin-painel-tabs.sql` — colaborador com painel só WhatsApp.
- `wa-inbox-zapi.sql` / `wa-inbox-conversa-vinculo.sql` — inbox.

---

## 8. Ambiente e segredos

- **Produção/homolog:** credenciais em ficheiro `.env` fora do Git (ex.: `public_html/aquaiot-v2/private/.env` no servidor).
- **URLs públicas da v2:** constante opcional `AQUAIOT_V2_PUBLIC_BASE` (ver `deploy/README.md`).

---

## 9. Operações, rede e observabilidade

| Tema | Documento |
|------|-----------|
| Healthcheck / Uptime Kuma | `deploy/concluido/MONITOR-HEALTH.md`, `deploy/concluido/UPTIME-KUMA-SERVIDOR.md`, `deploy/concluido/HEALTHCHECK-THRESHOLDS.md` |
| HTTP externos / timeouts | `deploy/concluido/HTTP-EXTERNAL-INVENTORY.md` |
| MQTT / supervisor | `deploy/concluido/SUPERVISOR-MQTT.md` |
| WireGuard / VPN para equipamentos | `deploy/concluido/WIREGUARD-CONFIG.md` |
| Request ID / latência | `deploy/concluido/REQUEST-ID-CORRELATION.md`, `deploy/pendente/F1-LATENCY-ACTIONS.md` |
| Sessão multi-nó / CSP / superfície | `deploy/pendente/D1-SESSAO-MULTI-NO.md`, `deploy/pendente/D2-CSP-STAGING.md`, `deploy/concluido/D2-ENDPOINTS-PUBLICOS.md` |
| Retenção de dados | `deploy/pendente/C1-RETENCAO-DADOS.md` |
| Arquitectura / roadmap | `deploy/pendente/PLANO-ACAO-ARQUITETURA.md`, `deploy/CHECKLIST-MELHORIAS.md` |
| **AdminLTE 4 piloto (homolog)** | `deploy/pendente/ADMINLTE4-PILOTO-HOMOLOG.md` |
| **QA abas admin LTE (homolog)** | `deploy/pendente/QA-ADMINLTE-HOMOLOG.md` |
| **Análise crítica e essencial** | `deploy/pendente/ANALISE-CRITICA-ESSENCIAL-PROJETO.md` |
| Proposta comercial IA (MVP) | `deploy/pendente/PROPOSTA-COMERCIAL-IA.md` |
| API parceiros (equipamentos / M2M) | `deploy/pendente/API-PARCEIROS-EQUIPAMENTOS.md`, SQL `deploy/sql/api-parceiros-completo.sql` |
| OpenClaw (gateway agentes / canais) | `deploy/pendente/OPENCLAW-INTEGRACAO.md` |
| Instagram — guia operacional | `deploy/concluido/INSTAGRAM-POSTAGEM-GUIA.md` |
| Instagram — crescimento e IA | `deploy/INSTAGRAM-CRESCIMENTO-VISIBILIDADE-IA.md` |
| Instagram — MVP / backlog | `deploy/pendente/INSTAGRAM-POSTAGEM-AUTOMATICA.md` |
| README da landing e app | `public_html/README.md` |

---

## 10. Testes e qualidade

- **Smoke API:** `deploy/scripts/smoke-api.sh` + `public_html/aquaiot-v2/tests/ApiContractSmoke.php`.
- **Unitários (v2):** `public_html/aquaiot-v2/tests/unit/` (bootstrap em `tests/unit/bootstrap.php`).
- **Composer:** `public_html/aquaiot-v2/composer.json` (dependências PHP da app v2).

---

## 11. SEO e conteúdo

- **Maturação Google:** `deploy/pendente/SEO-MATURACAO-GOOGLE.md`.
- Blog estático sob `public_html/public/blog/` (quando existir).

---

## 12. Fluxo sugerido para qualquer ajuste

1. Identificar **camada** (landing vs v2 vs deploy-only).
2. Procurar **action** ou **include** pelo nome ou grep em `api/actions/` / `includes/`.
3. Se tocar na API: validar CSRF, permissões e `action_groups` (**`deploy/concluido/CODE-REVIEW-API.md`**).
4. Se tocar em assets admin: incrementar versão em **`includes/asset_version.php`**.
5. Se tocar em SQL novo: adicionar ficheiro em **`deploy/sql/`** e referenciar neste doc ou no README do deploy.
6. Antes de produção: checklist **`deploy/CHECKLIST-MELHORIAS.md`** e **`deploy/README.md`** (secção final).

---

## 13. Manutenção deste documento

Use **este** ficheiro como índice; mantenha detalhes longos nos guias temáticos já existentes (secção 9 e `deploy/README.md`). Documentação **nova**: guias estáveis → `deploy/concluido/`; roadmaps e ideias em aberto → `deploy/pendente/`. Actualize também uma linha na secção 9 ou no `README.md` quando fizer sentido.
