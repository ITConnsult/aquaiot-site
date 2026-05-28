# Deploy homolog → produção

## Referência do projeto (mapa mestre)

Para **visão consolidada** do repositório (pastas, API, admin, landing, SQL, testes e ligação a todos os guias): **`deploy/REFERENCIA-PROJETO.md`**. Resumo técnico densificado (ambientes, BD, processos): **`aquaiot-overview.md`** na raiz do repositório — actualizar os três em conjunto quando mudar estrutura ou URLs.

## Organização em `deploy/`

| Local | Conteúdo |
|-------|----------|
| **`deploy/concluido/`** | Guias operacionais e documentação de **entregas já feitas** (monitor, healthcheck, WireGuard, code review, onboarding, WhatsApp inbox, Git/Nginx, rotação de logs, inventário HTTP, etc.). |
| **`deploy/pendente/`** | **Planos e backlog**: arquitectura por fases, melhorias de produto não fechadas, SEO, financeiro, CSP em produção, retenção C1, Fase 4, etc. |
| **`deploy/sql/`**, **`deploy/scripts/`**, **`deploy/logrotate.d/`** | Migrações SQL, scripts de smoke/CI/instalação, config de logrotate. |
| **Raiz de `deploy/`** | `README.md`, `REFERENCIA-PROJETO.md`, `CHECKLIST-MELHORIAS.md`, `run_*_migration.php`. |

## Landing (`public_html/`)

O `index.php` da landing mantém o `<head>`, dados iniciais e a cadeia de includes em `public_html/includes/`: **`landing_nav_hero.php`** até **`landing_cta_final.php`**, depois **`landing_footer.php`** e **`landing_scripts.php`**, que carrega o bundle JS (`landing_js_href()` / `landing_js_version()` em **`helpers.php`**: **`/js/landing.min.js`** se existir, senão **`/js/landing.js`**) com `defer` e `?v=mtime`. Após editar **`public_html/js/landing.js`**, correr **`npm run build:js`** (esbuild) — o script também copia para **`public_html/public/js/`** (docroot `public/`). **`npm run build`** faz CSS + JS — plano E2.x.

## Modelo Git (2 repositórios)

| Conteúdo | Pasta | Git |
|-----------|--------|-----|
| Landing + `public_html/` + **`public/`** (stubs, blog, assets, etc.) | `hmlg.aquaiot.com.br` | **Raiz** `.git` — branch **`develop`** |
| AquaIOT v2 (app) | `public_html/aquaiot-v2/` **ou** `public_html/public/aquaiot-v2/` (conforme docroot) | **Só** `aquaiot-v2/.git` — branch **`develop`** |

**Mesmo servidor físico:** os dois clones costumam viver na **mesma máquina** (homolog ou CI). Isso **não** os funde num único Git: são **dois repositórios** (dois `.git`), cada um com o seu **`git remote`** (ou sem remoto, até configurares `origin`). `git push` / `git pull` corre-se **dentro de cada pasta** — raiz e `aquaiot-v2/` — quando fores para produção.

**Não** criar `public_html/public/.git` outra vez. Se a confusão voltar, ver **`deploy/concluido/GIT-LIMPEZA.md`**.

**Produção** (Nginx em `public/`, repo em `public_html/aquaiot-v2/`): **`deploy/concluido/PRODUCAO-NGINX-GIT.md`**.

## URL canónica da app v2 (A3.2)

Evitar misturar com a **landing** em `public_html/index.php` e ficheiros estáticos na raiz do site.

| Ambiente | Onde entra o utilizador na app |
|----------|--------------------------------|
| **Homolog** | `https://hmlg.aquaiot.com.br/public/aquaiot-v2/` — login, admin, API em `…/aquaiot-v2/api/` |
| **Produção** | `https://aquaiot.com.br/aquaiot-v2/` — mesmo padrão |

Bookmarks, e-mails ao cliente e integrações devem usar estes prefixos. Documentação de monitor: **`deploy/concluido/MONITOR-HEALTH.md`**.

No `.env`, opcional **`AQUAIOT_V2_PUBLIC_BASE`** (URL absoluta sem barra final, ex. `https://hmlg.aquaiot.com.br/public/aquaiot-v2`) sobrepõe o valor derivado de `APP_URL` para links gerados em PHP (`aquaiot_v2_public_url()` — e-mail de aprovação de orçamento, etc.).

### Asaas (cobranças financeiro — opcional)

- **`ASAAS_API_KEY`**: chave da API (sandbox ou produção).
- **`ASAAS_API_URL`**: por omissão `https://sandbox.asaas.com/api/v3`; em produção usar `https://api.asaas.com/api/v3`.
- **`ASAAS_FALLBACK_CPFCNPJ`** (opcional): só dígitos; usado se não existir CPF/CNPJ num responsável activo do condomínio (útil em homologação).

Antes de usar `fin_gateway_asaas_criar`, aplicar **`deploy/sql/fin-cobrancas-gateway.sql`** na base (colunas em `fin_cobrancas`).

## Comandos úteis

```bash
cd /home/itconn13/web/hmlg.aquaiot.com.br

git status
git add -u
git add deploy/

git commit -m "Descrição curta da alteração"

# Remoto homolog — branch develop
# git remote add origin <url>
# git push -u origin develop
```

## Plano de melhorias (issues / checklist)

Ver **`deploy/CHECKLIST-MELHORIAS.md`**: fases 0–4, itens com checkbox, inventário de artefactos `aquaiot-v2` para deploy, e checklist pós-deploy.

### Code review API (D1.1) e smoke / contrato (E1)

- **`deploy/concluido/CODE-REVIEW-API.md`** — checklist para novas `api/actions/*` (CSRF, `require_perm`, plano, demo, Monitron).
- **`deploy/scripts/smoke-api.sh`** — chama `tests/ApiContractSmoke.php` no v2 (health; opcional login + CSRF + `alertas_get` + admin).

## Plano de arquitetura (operação / escala)

Ver **`deploy/pendente/PLANO-ACAO-ARQUITETURA.md`**.

### Orçamento, proposta comercial e financeiro (admin)

- **`deploy/pendente/PROPOSTA-COMERCIAL-IA.md`** — MVP web (orçamento, composição, proposta pública, assinatura, PDF com assembleia); IA Claude e conhecimento comercial pendentes.
- **`deploy/pendente/ORCAMENTO-FINANCEIRO-MELHORIAS.md`** — segurança (ex.: token na listagem), integridade, UX e ideias de produto (reajuste, export, gateway de pagamento).
- **`public_html/README.md`** — estrutura actual da landing (`landing_*.php`, `npm run build`) e pontos de entrada da app v2.

### OpenClaw (agentes IA + canais — estudo)

- **`deploy/pendente/OPENCLAW-INTEGRACAO.md`** — benefícios, riscos, fases de integração com a API AquaIOT e WhatsApp/Z-API existente (PoC recomendado só em homolog).

### Instagram (marketing — estudo)

- **`deploy/pendente/INSTAGRAM-POSTAGEM-AUTOMATICA.md`** — MVP postagem Instagram (IA, preview, aprovação, cron); OAuth conectado; secção 10 = próximos passos.

### Novos desenvolvedores e alertas / PWA

- **`deploy/concluido/ONBOARDING-DESENVOLVEDORES.md`** — visão técnica da app v2: pastas, fluxo de dados da API, módulos, integrações, crons, decisões de arquitectura e ligações ao resto da documentação.
- **`deploy/pendente/BACKLOG-ALERTAS-PWA.md`** — análise resumida de alertas + PWA/Web Push e **backlog sequenciado** (correcções e melhorias).

### Healthcheck e monitor (Fase A2)

- **`deploy/concluido/MONITOR-HEALTH.md`** — URL, `strict=1`, exemplo Uptime Kuma.  
- **`deploy/concluido/UPTIME-KUMA-SERVIDOR.md`** — passo a passo para montar o servidor do Uptime Kuma (Docker, TLS, alertas e backup).  
- **`deploy/concluido/HEALTHCHECK-THRESHOLDS.md`** — variáveis `HEALTHCHECK_MAX_*_SEC` e defaults.

### Resiliência — HTTP e MQTT (Fase B)

- **`deploy/concluido/WIREGUARD-CONFIG.md`** — VPN WireGuard: chaves, `wg-quick`, firewall, Mikrotik e ligação ao acesso RFC1918 no código (`MikrotikRestClient` / SNMP).  
- **`deploy/concluido/HTTP-EXTERNAL-INVENTORY.md`** — Monitron, Mikrotik, BCB, ViaCEP, Anthropic, timeouts (`B1.1`).  
- **`deploy/concluido/SUPERVISOR-MQTT.md`** — Supervisor ou systemd para `mqtt_collector.php`, teste de restart, `LimitNOFILE` (`B2.2`).  
- Circuit breaker Monitron: **`lib/CircuitBreaker.php`** no repo v2 (`B1.2`); estado em `aq_config` (`cb_monitron_nivel_hist`, `cb_monitron_eventos`).  
- Concorrência **`nivel_historico`**: **`deploy/concluido/B1-NIVEL-HISTORICO-CONCURRENCY.md`** (`B1.3`).

### `aq_config` / rate limit (B3)

- **`deploy/pendente/B3-AQ-CONFIG-METRICS.md`** — queries e grep para investigar `rl_*` / `hb_*` antes de Redis (`B3.1`).

### Observabilidade — Request ID (Fase F)

- **`deploy/concluido/REQUEST-ID-CORRELATION.md`** — `X-Request-Id`, grep em `error_log` JSON da API e exemplo `log_format` Nginx (`F1.1`).  
- **`deploy/pendente/F1-LATENCY-ACTIONS.md`** — opções para p95 por `action` (`F1.2`, decisão antes de codificar).

### Dados — retenção (C1)

- **`deploy/pendente/C1-RETENCAO-DADOS.md`** — política sugerida (`mcx_leituras`, `rede_metricas`, `aq_historico_cache`).  
- **`deploy/sql/c1-retencao-purge-example.sql`** — modelo de `DELETE` (não executar sem revisão).

### Sessão multi-nó e superfície web (D1 / D2)

- **`deploy/pendente/D1-SESSAO-MULTI-NO.md`** — quando ativar sticky ou Redis (`D1.3`).  
- **`deploy/pendente/D2-CSP-STAGING.md`** — CSP `Report-Only` em homolog (`D2.1`).  
- **`deploy/concluido/D2-ENDPOINTS-PUBLICOS.md`** — `$_csrf_public`, `health.php`, CORS (`D2.2`).

### Rotação de logs (Fase A1)

- Config modelo: **`deploy/logrotate.d/aquaiot-v2.conf`**
- Instruções e checklist A1.3: **`deploy/concluido/LOGS-ROTACAO.md`**
- Instalação rápida (Linux): `bash deploy/scripts/install-logrotate-aquaiot.sh`

## Antes de publicar em produção

1. `npm run build:css` na raiz (Tailwind em `public_html/assets/css/` e cópia em `public_html/public/assets/css/`).
2. Push do repo **raiz** + push do repo **`aquaiot-v2/`** (cada um com o seu `origin`).
3. No servidor de produção: repetir o mesmo modelo (sem `.git` em `public/`).
4. Após copiar o v2: correr o **checklist pós-deploy** em **`deploy/CHECKLIST-MELHORIAS.md`** (Fase 0.3).
