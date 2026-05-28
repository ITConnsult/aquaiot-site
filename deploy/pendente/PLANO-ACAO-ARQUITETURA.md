# Plano de ação — arquitetura, escala e dívida técnica (AquaIOT)

Documento operacional: **melhorias incrementais**, sem reescrita total.  
Alinhado à análise de produção (dois docroots, API monolítica, MySQL, Monitron/MQTT, crons, sessão).

**Como usar:** marcar datas e responsáveis; fechar itens com evidência (link PR, ticket, ou “feito em servidor X”).

---

## Síntese — visão SaaS em produção *(análise incremental, sem reescrita total)*

Leitura do produto como **SaaS B2B** (gestão hídrica / condomínios / operação). Os itens abaixo **não duplicam** as tabelas A–F: cruzam **risco** com a fase onde já está planeada a mitigação.

### Arquitectura e modelo

| Tópico | Situação | Onde tratar |
|--------|-----------|-------------|
| **Monólito PHP + `?action=`** | Adequado para evolução incremental; fronteira clara (`action_map.php`). | Manter checklist **D1.1** em novas acções. |
| **API + páginas no mesmo processo** | Risco de **ficheiros grandes** e regras duplicadas (página vs API). | **E2.x** + extracção por domínio (`lib/` / includes) sem novo runtime. |
| **Dois docroots** (`public_html` vs `aquaiot-v2` sob `public`) | Risco operacional: `.env`, rewrites, caches divergentes. | **A3** + contrato de deploy; documentar caminho canónico por ambiente. |
| **`config.php` extenso** | Dificulta testes e onboarding; “god module”. | **E2** por sprint: partir em módulos (env, mail, helpers de domínio). |

### Escala, disponibilidade e dependências

| Risco | Nota | Plano existente |
|-------|------|-----------------|
| **Sessão PHP** com vários nós sem afinidade | Perda de login / inconsistência. | **D1.3** (sticky ou Redis); ADR `D1-SESSAO-MULTI-NO.md`. |
| **Rate limit em MySQL (`rl_*`)** | Contenção de escrita sob abuso ou muitas chaves. | **B3.1** métricas; **B3.2** Redis só com evidência. |
| **MySQL único** para OLTP + relatórios pesados | Gargalo de CPU/IO. | **C1.1** índices/EXPLAIN; **C2.1** réplica read-only (gatilho). |
| **Monitron / HTTP externos** | Cauda de latência e SPOF lógico. | **B1.2** circuit breaker; inventário **B1.1**. |
| **Crons / MQTT** | Corridas e processo caído. | **B2.1**–**B2.2**; health **A2**. |

### Dívida técnica e qualidade

| Tema | Acção incremental |
|------|-------------------|
| **Testes** | Smoke **E1** é mínimo; acrescentar contratos para acções críticas (login, `require_perm`, consumo/histórico) quando tocar nesses fluxos. |
| **Superfície segura** | Manter **D2.2** anual + **D1.2** ao abrir domínios; **D2.1** CSP em homolog. |
| **Observabilidade** | **F1.1** request-id; **F1.2** latência por `action` só após decisão “go”. |

### Oportunidades transversais (produto + plataforma)

| Oportunidade | Nota |
|--------------|------|
| **Filas assíncronas** | E-mails, relatórios pesados, webhooks: começar com **tabela + cron** antes de infra dedicada. |
| **Cache além do pedido** | `plano_features` / permissões: TTL curto (app ou Redis) com invalidação em mutações admin. |
| **OpenAPI / contrato estável** | Só para endpoints públicos ou parceiros — reduz regressão sem reescrever o front. |
| **Orçamento + financeiro (admin)** | Análise de riscos, integridade e backlog de produto: **`deploy/pendente/ORCAMENTO-FINANCEIRO-MELHORIAS.md`**. |

---

## Resumo — feito no repo vs o que falta *(2026-04-10)*

### Concluído no repositório (código + `deploy/`)

| Fase | Itens |
|------|--------|
| **A1** | A1.1–A1.2 logrotate + docs; **validado em servidor** (ver `LOGS-ROTACAO.md`). |
| **A2** | A2.2 thresholds (`HEALTHCHECK-THRESHOLDS.md`); guia monitor (`MONITOR-HEALTH.md`). |
| **A3** | A3.1 contrato deploy (`CHECKLIST-MELHORIAS.md`, `GIT-LIMPEZA.md`); A3.2 URL canónica (`README.md`). |
| **B1** | B1.1 inventário HTTP; B1.2 `lib/CircuitBreaker.php` + uso em `historico.php` / `client.php`; B1.3 `flock` + doc concorrência. |
| **B2** | B2.1 lock `cron_alertas.php`; B2.2 doc Supervisor/systemd (`SUPERVISOR-MQTT.md`). |
| **B3** | B3.1 guia de métricas / queries (`B3-AQ-CONFIG-METRICS.md`). **B3.2** não iniciado (só após evidência). |
| **C1** | C1.1 rotina EXPLAIN no checklist; C1.2 ADR retenção + SQL exemplo (execução **não** feita — só doc). |
| **D1** | D1.1 `CODE-REVIEW-API.md`; **D1.2** origem homolog em CORS (`api/index.php`: `https://hmlg.aquaiot.com.br`); D1.3 ADR sessão multi-nó (`D1-SESSAO-MULTI-NO.md`). |
| **D2** | D2.1 guia CSP staging; D2.2 inventário endpoints públicos. |
| **E1** | E1.1 `deploy/scripts/smoke-api.sh`; E1.2 `tests/ApiContractSmoke.php` + checklist 0.3. |
| **E2** | E2.x landing: **`public_html/includes/landing_*.php`** (nav → CTA) + **`landing_footer.php`** + **`landing_scripts.php`** (carrega **`/js/landing.min.js`** via esbuild + `defer` + `?v=mtime`); `public_html/index.php` mantém `<head>`, `body[data-wa]` e cadeia de `include`. **E2.2** alinhado à Fase 1 do checklist. |
| **F1** | F1.1 correlação `X-Request-Id` (`REQUEST-ID-CORRELATION.md`); F1.2 nota de desenho (`F1-LATENCY-ACTIONS.md`). |

### Pendente na **operação** (não só Git)

| # | Nota |
|---|------|
| **A2.1** | Criar monitor externo (ex. Uptime Kuma) com `health.php?secret=…&strict=1` e **teste de alerta**; secret só no `.env`. |
| **B2.2** | Confirmar processo MQTT sob Supervisor/systemd e **um restart** após falha por ambiente. |
| **B2.3** | Após incidentes ou 2 semanas de dados: rever falsos positivos/negativos e afinar `HEALTHCHECK_MAX_*` no `.env`. |
| **A1.3** | Rever periodicamente (`git grep` / credenciais) conforme `LOGS-ROTACAO.md`. |
| **C1.1** | Executar rotina mensal EXPLAIN (primeira ronda fica com a equipa DBA/ops). |
| **C1.2** | Decidir prazos legais/negócio, backup, **só então** agendar cron de purge (não automatizado no repo). |
| **D2.1** | Aplicar header CSP **Report-Only** no Nginx de **homolog** e validar violações (doc pronta, header ainda manual no servidor). |
| **D2.2** | Revisão **anual** da tabela de endpoints públicos (atualizar doc se `$_csrf_public` mudar). |
| **B3.1** | Guia no repo (`B3-AQ-CONFIG-METRICS.md`); **executar** queries/grep na BD quando houver suspeita de contenção (ação na ops, não no Git). |

### Pendente por **gatilho** (só quando a infra/negócio justificar)

| # | Quando |
|---|--------|
| **B3.2** | Só após evidência de B3.1 + decisão: ADR migração Redis para `rl_*` (TTL). |
| **C2.1** | CPU/IO de BD em gargalo → réplica read-only + desenho `db_read()`. |
| **D1.2** | Cada **novo** domínio (além de prod + `hmlg` já na lista) → atualizar CORS em `api/index.php` + nota no PR. |
| **D1.3 (implementação)** | ADR já existe; **ativar** sticky ou Redis só com 2+ nós PHP. |
| **E2.x** | Continuar a **modularizar** `public_html/index.php` (outras secções) ou ficheiros grandes noutro docroot — por sprint; **E2.2** manutenção de assets. |
| **F1.2 (código)** | Nota de desenho em `deploy/pendente/F1-LATENCY-ACTIONS.md`; **implementar** só após decisão “go”. |

### Fase G — produto / diferenciação *(cliente)*

| Estado | Nota |
|--------|------|
| **Backlog documentado** | Secção **Fase G** neste ficheiro (G1–G5). Priorização com produto/vendas; fechar itens com ticket ou sprint. |

---

## Legenda de prioridade

| P | Significado |
|---|-------------|
| **P0** | Risco ou impacto direto em produção / segurança / dados |
| **P1** | Escalabilidade, custo operacional ou regressão frequente |
| **P2** | Qualidade, DX, preparação futura |

---

## Fase A — Estabilizar operação e superfície (1–3 semanas)

### A1. Logs e disco (P0)

| # | Ação | Entregável | Critério de pronto |
|---|------|------------|-------------------|
| A1.1 | Configurar **rotação** de `aquaiot-v2/api/error_log` (logrotate ou equivalente no painel do hosting) | `deploy/logrotate.d/aquaiot-v2.conf` + `LOGS-ROTACAO.md` + `deploy/scripts/install-logrotate-aquaiot.sh` | Instalar em `/etc/logrotate.d/` em cada servidor; `logrotate -d` OK |
| A1.2 | Revisar **logs de cron** (`cron_alertas`, `coletor_rede`, `mqtt_collector`) — mesmo padrão | **Incluído** no `aquaiot-v2.conf`: `…/aquaiot.com.br/logs/*` + fallback `/var/log/aquaiot_*.log` | Mesmo critério que A1.1 |
| A1.3 | Confirmar que **credenciais** não estão em repositórios; `.env` só em `private/` com permissões restritas | Comandos em `LOGS-ROTACAO.md` | `git grep` na raiz + no repo `aquaiot-v2/` sem hits em tracked files |

**Estado A1:** concluído no repo e **validado em servidor** (`LOGS-ROTACAO.md` critérios `[x]`, `cmp` com `/etc/logrotate.d/`).

### A2. Healthcheck e alertas (P1)

| # | Ação | Entregável | Critério de pronto |
|---|------|------------|-------------------|
| A2.1 | Ligar **monitor externo** (Uptime Kuma / similar) à URL `health.php` com `secret` + `strict=1` | **`deploy/concluido/MONITOR-HEALTH.md`** (URL, `strict=1`, exemplo); secret só na ops | Equipa cria o monitor e faz **um teste de alerta**; marcar aqui quando feito |
| A2.2 | Documentar **thresholds** `HEALTHCHECK_MAX_*_SEC` por ambiente se os crons forem diferentes | **`deploy/concluido/HEALTHCHECK-THRESHOLDS.md`** (defaults + tabela) | Ajustar `.env` após 2 semanas se necessário |

**Estado A2:** documentação no repo — **A2.1** depende exclusivamente da **ops** (monitor + alerta de teste).

### A3. Superfície e deploy (P1)

| # | Ação | Entregável | Critério de pronto |
|---|------|------------|-------------------|
| A3.1 | **Contrato único de deploy**: lista “sempre copiar / sempre git pull” para v2 vs raiz do site | **`CHECKLIST-MELHORIAS.md`** secção *Contrato de deploy* + link em **`GIT-LIMPEZA.md`** | Tabela raiz vs v2 visível |
| A3.2 | Definir **URL canónica da app v2** (path ou subdomínio) na documentação interna | **`deploy/README.md`** secção *URL canónica* | Homolog + prod explícitos |

**Estado A3:** concluído no repo.

---

## Fase B — Resiliência e dependências externas (2–6 semanas)

### B1. Monitron e workers PHP longos (P1)

| # | Ação | Entregável | Critério de pronto |
|---|------|------------|-------------------|
| B1.1 | Inventariar **todas** as chamadas HTTP externas (Monitron, Mikrotik, etc.) e timeouts | **`deploy/concluido/HTTP-EXTERNAL-INVENTORY.md`** (tabela + notas push/MQTT) | Lista completa no repo |
| B1.2 | Extrair **circuit breaker** mínimo (contador de falhas + backoff + “degraded” JSON) para um `lib/` partilhado | **`lib/CircuitBreaker.php`** (`aq_config` chave `cb_*`) | `historico.php` (`nivel_historico`, `consumo_volume`) + **`api/actions/client.php`** (`eventos`) |
| B1.3 | Avaliar **limite de concorrência** por sessão/utilizador em `nivel_historico` (ex.: semáforo em cache ou fila) | **`deploy/concluido/B1-NIVEL-HISTORICO-CONCURRENCY.md`** + `flock` por `aq_id` em `historico.php` | Um pedido pesado / utilizador / nó PHP; 429 `nivel_historico_busy` se paralelo |

### B2. Crons e MQTT (P1)

| # | Ação | Entregável | Critério de pronto |
|---|------|------------|-------------------|
| B2.1 | Rever **locks / sobreposição** em `cron_alertas.php` e outros crons (ficheiro lock como `coletor_rede`) | **`cron_alertas.php`**: `flock` em `…/aquaiot_cron_alertas.lock` (mesmo padrão que `coletor_rede`) | Segunda instância sai com código 0; sem corridas por cron duplicado |
| B2.2 | **Supervisor** (ou systemd) para `mqtt_collector.php` — confirmar restart automático e `LimitNOFILE` se necessário | **`deploy/concluido/SUPERVISOR-MQTT.md`** (exemplos + teste de restart) | Ops: processo sob supervisão; **um** restart após falha testado em cada ambiente |
| B2.3 | Heartbeat: após incidente, confirmar que `hb_*` reflete realidade (falso positivo/negativo) | Ajuste de `HEALTHCHECK_MAX_*` | Monitor estável 2 semanas |

### B3. `aq_config` e rate limit (P2 até haver evidência)

| # | Ação | Entregável | Critério de pronto |
|---|------|------------|-------------------|
| B3.1 | **Métricas**: contar escritas/segundo ou slow queries em chaves `rl_*` / `hb_*` (MySQL slow log filtrado) | **`deploy/pendente/B3-AQ-CONFIG-METRICS.md`** (queries + grep) | Relatório one-shot na ops quando suspeita de contenção |
| B3.2 | Se contenção comprovada: plano de migração **Redis** só para rate limit (TTL nativo) | ADR curto | Só executar se B3.1 justificar |

**Estado B (parcial, repo):** **B1.x**, **B2.1**, **B2.2** (doc), **B3.1** (guia métricas) no repo. **B2.2** restart testado, **B2.3** e **B3.1** (execução de queries) na **ops**; **B3.2** aguarda evidência.

---

## Fase C — Dados e performance MySQL (contínuo, revisões mensais)

**Estado C1 (repo):** *(2026-04-10)* **C1.1** rotina no checklist; **C1.2** ADR + SQL exemplo — execução de purge **condicionada** a decisão interna e backup.

### C1. Índices e queries (P1)

| # | Ação | Entregável | Critério de pronto |
|---|------|------------|-------------------|
| C1.1 | Manter rotina: **EXPLAIN** nas 5 queries mais lentas do slow log (por mês) | **`CHECKLIST-MELHORIAS.md`** secção *C1.1 — Slow query* | Índice ou reescrita documentada quando aplicável |
| C1.2 | Política de **retenção** para `mcx_leituras`, `rede_metricas`, `aq_historico_cache` (arquivo vs purge) | **`deploy/pendente/C1-RETENCAO-DADOS.md`** + **`deploy/sql/c1-retencao-purge-example.sql`** (modelo) | Prazos e purge acordados; executar cron só após decisão + backup |

### C2. Leituras pesadas (P2 / gatilho de escala)

| # | Ação | Entregável | Critério de pronto |
|---|------|------------|-------------------|
| C2.1 | Quando CPU/IO de BD for gargalo: **réplica read-only** para relatórios (Fase 4 do checklist) | Desenho de conexão `db_read()` opcional | Só após decisão de infra |

---

## Fase D — Segurança e consistência de código (paralelo às fases A–C)

**Estado D (repo, doc):** **D1.1** checklist API; **D1.2** homolog na lista CORS; **D1.3** ADR multi-nó; **D2.1** guia CSP staging; **D2.2** inventário endpoints públicos. **D1.2** continua a aplicar-se a **novos** domínios.

### D1. API e sessão (P1–P2)

| # | Ação | Entregável | Critério de pronto |
|---|------|------------|-------------------|
| D1.1 | **Checklist de code review** para novas `api/actions/*`: CSRF, `require_perm`, `require_plano`, demo, Monitron | **`deploy/concluido/CODE-REVIEW-API.md`** + link em **`deploy/README.md`** | Checklist versionada; PRs podem colar link na descrição |
| D1.2 | Rever **CORS** ao mudar domínios (homolog/prod); manter lista explícita | `api/index.php` — prod + **`https://hmlg.aquaiot.com.br`** *(2026-04-10)* | Novos hosts: mesmo ficheiro + smoke credentialed |
| D1.3 | **Sessão multi-nó** (Redis ou sticky LB): ADR “quando ativamos” | **`deploy/pendente/D1-SESSAO-MULTI-NO.md`** | Gatilho 2+ nós / LB; opções sticky vs Redis |

### D2. Headers e superfície web (P2)

| # | Ação | Entregável | Critério de pronto |
|---|------|------------|-------------------|
| D2.1 | Avaliar **CSP** progressivo (report-only primeiro) na landing e v2 | **`deploy/pendente/D2-CSP-STAGING.md`** (exemplo Nginx report-only) | Aplicar header só em homolog; validar relatório antes de produção |
| D2.2 | Revisão periódica de **endpoints públicos** (`$_csrf_public` e rotas sem auth) | **`deploy/concluido/D2-ENDPOINTS-PUBLICOS.md`** (revisão anual) | Tabela `$_csrf_public` + `health.php` + nota CORS |

---

## Fase E — Qualidade e regressão (contínuo)

**Estado E1 (repo):** **E1.1** e **E1.2** entregues; **CI opcional** a invocar `smoke-api.sh` ainda por configurar na vossa ferramenta.

**Estado E2 (repo):** **E2.x** na **landing**: partials PHP + **`js/landing.min.js`** (esbuild a partir de `landing.js`) + **`landing_scripts.php`** / footer; `admin.php` v2 já estava modular por includes.

### E1. Testes (P1)

| # | Ação | Entregável | Critério de pronto |
|---|------|------------|-------------------|
| E1.1 | **Smoke** pós-deploy: script ou checklist manual (login, POST com CSRF, health) | **`deploy/scripts/smoke-api.sh`** + entrada em **0.3** do checklist | Um comando (`bash deploy/scripts/smoke-api.sh`) com `AQ_SMOKE_BASE_URL` |
| E1.2 | **Testes de contrato** mínimos na API: `login`, `me`, 1 action cliente, 1 admin | **`tests/ApiContractSmoke.php`** (CLI, sem PHPUnit) | `php tests/ApiContractSmoke.php` com env documentados no cabeçalho do ficheiro |

### E2. Dívida em ficheiros grandes (P2)

| # | Ação | Entregável | Critério de pronto |
|---|------|------------|-------------------|
| E2.1 | Por sprint: extrair **1 módulo** de `admin.php` / legado `index.php` para includes (padrão v2) | **`landing_*.php`** + **`landing_scripts.php`** (`landing.min.js` + `build:js`) + **`landing_footer.php`** | Landing modular; JS minificado (esbuild) + cache-bust |
| E2.2 | Manter padrão v2: **CSS/JS/HTML** em ficheiros dedicados onde ainda não estiver | Alinhado ao checklist Fase 1 | Menos diffs ruidosos |

---

## Fase F — Observabilidade avançada (P2)

| # | Ação | Entregável | Critério de pronto |
|---|------|------------|-------------------|
| F1.1 | Correlacionar **`X-Request-Id`** com logs de proxy (Nginx) e `error_log` JSON da API | **`deploy/concluido/REQUEST-ID-CORRELATION.md`** (grep + `log_format` Nginx) | Equipa consegue saltar de ID → log API → access log |
| F1.2 | Opcional: métrica de **latência p95** por `action` (amostragem em log ou tabela leve) | **`deploy/pendente/F1-LATENCY-ACTIONS.md`** (opções + trade-offs) | Decisão go/no-go antes de codificar |

---

## Mapa rápido: problema → fases

| Tema | Fases |
|------|--------|
| Dois docroots / deploy | A3 |
| Monitron / workers longos | B1 |
| Crons / MQTT | B2 |
| `aq_config` / rate limit | B3 |
| MySQL índices / retenção | C1, C2 |
| Sessão multi-nó | D1.3 |
| Segurança headers / público | D2 |
| Logs sem rotação | A1 |
| Health / alertas | A2 |
| Testes / regressão | E1 |
| Ficheiros grandes | E2 |
| Request ID / métricas | F1 |
| Síntese SaaS / arquitectura | Secção *Síntese — visão SaaS* (este doc) |
| Diferenciação cliente | **Fase G** (abaixo) |
| Orçamento / financeiro admin | **`ORCAMENTO-FINANCEIRO-MELHORIAS.md`** |

---

## Fase G — Produto e diferenciação *(perspectiva cliente / síndico / gestor)*

Objetivo: melhorias **perceptíveis** no dia a dia e argumentos comerciais claros, **sem** depender de reescrita da plataforma. Priorizar por impacto × esforço; marcar dono e data.

### G1. Confiança e transparência (alto valor emocional)

| # | Ideia | Valor para o cliente | Esforço relativo |
|---|--------|----------------------|------------------|
| G1.1 | **Cartão “saúde da ligação”** — última telemetria, atraso vs. esperado, texto simples (“tudo dentro do normal” / “verificar equipamento”). | Reduz ligações de pânico; aumenta confiança. | Baixo–médio (UI + dados já existentes). |
| G1.2 | **Relatório mensal PDF** (consumo, picos, alarmes resolvidos) com logo do condomínio — envio por e-mail ou download. | Assembleias e prestação de contas. | Médio (template + job assíncrono recomendado). |
| G1.3 | **Ligação de leitura partilhável** (token read-only, prazo curto) para assembleia ou consultor — só leitura. | Diferencial vs. “screenshot do painel”. | Médio (token + rota segura). |

### G2. Inteligência operacional (diferencial técnico moderado)

| # | Ideia | Valor para o cliente | Esforço relativo |
|---|--------|----------------------|------------------|
| G2.1 | **Comparar consumo** com o mesmo mês do ano anterior ou média móvel — alerta só quando desvio > limiar configurável. | Detecção precoce de fugas ou hábito anómalo. | Baixo–médio (queries + regra + notificação). |
| G2.2 | **Metas de consumo** por condomínio (meta mensal) + indicador visual no painel. | Engajamento síndico / ESG. | Baixo. |
| G2.3 | **Resumo em linguagem natural** (IA já existente no produto): “O que mudou esta semana?” com base em eventos e consumo. | Acessível a não técnicos. | Médio (prompt + cache + limites de custo). |

### G3. Comunicação e mobilidade

| # | Ideia | Valor para o cliente | Esforço relativo |
|---|--------|----------------------|------------------|
| G3.1 | **Canal crítico opcional** (ex. WhatsApp Business / webhook) para alarmes graves — além de e-mail e push. | Onde o síndico realmente olha. | Médio–alto (provedor, opt-in, templates). |
| G3.2 | **PWA / atalho** — reforçar “instalar no telemóvel” e último estado offline no painel v2/clássico. | Uso em campo (poço, telhado). | Baixo–médio. |

### G4. Integração e ecossistema (diferencial B2B forte)

| # | Ideia | Valor para o cliente | Esforço relativo |
|---|--------|----------------------|------------------|
| G4.1 | **API read-only** (chave por condomínio, escopos) para ERP / contabilidade / portaria — leituras e totais. | Integradores escolhem a AquaIOT. | Médio–alto (auth, docs, limites). |
| G4.2 | **Exportação agendada** (CSV/Excel) para pastas ou e-mail — consumo e eventos. | Rotina administrativa sem login diário. | Médio. |

### G5. Onboarding e suporte

| # | Ideia | Valor para o cliente | Esforço relativo |
|---|--------|----------------------|------------------|
| G5.1 | **Checklist de primeiro acesso** (ativar alertas, convidar utilizadores, explicar plano). | Menos churn nos primeiros 30 dias. | Baixo. |
| G5.2 | **Centro de ajuda contextual** (tooltips + links “o que é este número?” nos cartões do painel). | Menos tickets L1. | Baixo. |

**Critério de priorização sugerido:** (1) G1.1 + G5.1 + G2.2 — vitrine rápida; (2) G1.2 ou G4.1 conforme **ICP** (condomínio vs. integrador); (3) G3.1 quando houver capacidade de operar canal externo com SLA.

---

## Ordem sugerida de execução (primeiras 4 semanas)

1. **Semana 1:** A1 (logs) ✅ · A3 (deploy + URL) ✅ · A2.2 (thresholds doc) ✅ · **A2.1** (criar monitor na ops, em curso).  
2. **Semana 2:** B2.1–B2.2 (crons/MQTT) ✅ repo · B1.1 (inventário HTTP) ✅ repo · validação ops (restart MQTT, monitor A2.1).  
3. **Semana 3:** B1.2 (circuit breaker) ✅ repo · C1.1 (rotina slow query no checklist) ✅ repo · primeira execução mensal EXPLAIN fica agendada à equipa.  
4. **Semana 4:** E1.1–E1.2 (smoke + contrato CLI) ✅ repo · D1.1 (checklist review API) ✅ repo · opcional: job CI a invocar o mesmo script.

**Depois das 4 semanas (já no repo):** B1.3 · C1.2 (doc) · D1.3 (ADR) · D2.x · F1.1 · **E2.x** (landing modular: partials + footer + scripts include) · **D1.2** (CORS homolog) — ver tabela *Resumo* acima.

As fases **C2.1**, **B3.2** e a **implementação** de **D1.3** (Redis/sticky) ficam **condicionadas** a gatilhos de infra. **B3.1** e **F1.2** são melhorias opcionais até haver necessidade.

---

## Revisão do plano

- **Trimestral:** rever prioridades P0/P1, estado do slow log, tamanho de logs, incidentes.  
- **Após cada release maior:** smoke E1.1 + verificar health A2.  
- **Semestral (produto):** rever **Fase G** — fechar entregues, reordenar por feedback de clientes e vendas.

---

*Última atualização: 2026-04-10 — **ORCAMENTO-FINANCEIRO-MELHORIAS.md** (análise orçamento/financeiro). Síntese SaaS + Fase G. E2: `npm run build:js` (esbuild) + `landing.min.js`; contacto: validação `Origin`/`Referer` + `X-Frame-Options`; `window.toggleFaq`.*
