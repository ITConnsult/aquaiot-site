# Plano de melhorias AquaIOT (issues / checklist)

Documento vivo: marcar `[x]` quando concluído. Esforço: **S** pequeno, **M** médio, **L** grande.

Legenda de fases: **0** estabilizar · **1** código · **2** observabilidade · **3** performance · **4** escala dura.

---

## Fase 0 — Estabilizar deploy e rotina (S)

- [x] **0.1** Inventário de artefactos `aquaiot-v2` para copiar/commitar em sync homolog → prod (secção abaixo).
- [ ] **0.2** `git push` do repo **raiz** (`develop`) e do repo **`aquaiot-v2/`** (`develop`), e equivalente em **produção** (`main`), quando a política da equipa permitir.
  - **Raiz** (`hmlg.aquaiot.com.br`): neste workspace **não há `git remote`** configurado — configurar `origin` ou arquivar estes ficheiros `deploy/` noutro fluxo.
  - **`aquaiot-v2/`**: se `origin` for o clone de produção (path local), `git push origin develop` alinha o outro lado (executar sempre que `develop` estiver ahead).
- [ ] **0.3** Checklist pós-deploy (correr após cada publicação v2).

### 0.1 — Artefactos `public_html/public/aquaiot-v2/` (homolog)

Ao alterar a app, rever estes caminhos antes de commit / `cp` para prod:

| Área | Caminhos típicos |
|------|-------------------|
| **Entrada PHP** | `admin.php`, `login.php`, `vendedor.php`, `dashboard.php`, `dashboard_nivel.php`, `config.php`, `api/index.php`, outros `.php` alterados |
| **Includes** | `includes/require_admin_session.php`, `includes/require_vendedor_session.php`, `includes/asset_version.php`, `includes/admin_*.php`, `includes/vendedor_body.php`, novos includes |
| **Landing (raiz site)** | `public_html/index.php`, `public_html/js/landing.js` (+ `npm run build:js` → `landing.min.js` e cópia em `public_html/public/js/`), `public_html/includes/helpers.php`, `public_html/includes/landing_*.php`, `public_html/config.php` (repo raiz, não `aquaiot-v2/`) |
| **API** | `api/actions/*.php` |
| **Assets estáticos** | `assets/css/*.css` (incl. `vendedor-portal.css`), `assets/js/*.js` (incl. `vendedor-portal.js`) |
| **Libs / vendor** | `lib/*.php`; se mudou `composer.json` → `composer install` e commit de `composer.lock` + `vendor/` conforme política do projeto |
| **Cron / CLI** | `mqtt_collector.php`, `cron_alertas.php`, `coletor_rede.php`, … se alterados |
| **Testes smoke** | `tests/ApiContractSmoke.php`; script raiz `deploy/scripts/smoke-api.sh` |
| **Observabilidade** | `api/health.php`, `lib/OpsHeartbeat.php`, `lib/ApiObservability.php`, `api/index.php` |
| **Cache HTTP estático** | `assets/css/.htaccess`, `assets/js/.htaccess`, `js/.htaccess`, `icons/.htaccess` |
| **SQL / performance** | `deploy/sql/fase3-aquaiot-indexes.sql`, `deploy/sql/c1-retencao-purge-example.sql` (só após decisão C1.2); `api/actions/historico.php` (lookup cache) |
| **Protecção** | `.htaccess`, `storage/.htaccess` |

**Produção:** espelho habitual em `…/aquaiot.com.br/public_html/aquaiot-v2/` (confirmar caminho no servidor; pode existir symlink `public/public/aquaiot-v2` → mesmo destino).

### Contrato de deploy — qual repositório? (A3.1)

| O que alteraste | Onde fazer `git commit` / `git pull` | Pasta típica (homolog) |
|-----------------|--------------------------------------|-------------------------|
| Landing, `public_html/` geral, Tailwind raiz, ficheiros em `public/` (stubs, assets do site) | **Repo raiz** `hmlg.aquaiot.com.br/.git` | `…/hmlg.aquaiot.com.br/` |
| AquaIOT v2 (PHP app: admin, API, dashboards, `lib/`, `api/`, `includes/`, crons na pasta v2) | **Repo** `public_html/public/aquaiot-v2/.git` | `…/public/aquaiot-v2/` |
| Só documentação de deploy / planos (`deploy/*`) | **Repo raiz** (pasta `deploy/` está na raiz) | `…/hmlg.aquaiot.com.br/deploy/` |

**Nunca** voltar a criar `public_html/public/.git`. Sincronizar homolog → prod: commit no repo certo, depois `pull` ou `cp` no servidor alvo conforme `deploy/README.md`.

**Comando exemplo** (ajustar `SRC` / `V2`):

```bash
SRC=/home/itconn13/web/hmlg.aquaiot.com.br/public_html/public/aquaiot-v2
V2=/home/itconn13/web/aquaiot.com.br/public_html/aquaiot-v2
# Exemplo: só ficheiros tocados nesta entrega
/bin/cp -f "$SRC/admin.php" "$V2/admin.php"
# …repetir por cada ficheiro ou usar rsync com include cuidadoso
```

### 0.3 — Checklist pós-deploy (manual)

- [ ] **Smoke API (E1.1):** `bash deploy/scripts/smoke-api.sh` com `AQ_SMOKE_BASE_URL` (obrigatório) e, se possível, `AQ_SMOKE_EMAIL` / `AQ_SMOKE_PASSWORD` / `AQ_SMOKE_SISTEMA` (+ admin opcional) — ver comentários no script.
- [ ] Abrir **login** e autenticar.
- [ ] Abrir **admin**: Visão geral, uma aba com gráfico (Chart.js), **Rede** ou **Financeiro** (JS modular), **QR bomba** se aplicável.
- [ ] Abrir **dashboard** (cliente) e **dashboard nível** se usados.
- [ ] **Portal vendedor** (se em uso).
- [ ] Um **POST** que exija CSRF (ex.: acção benigna no admin) — confirmar que não devolve 403 por token.
- [ ] **Fundo** (`aquaiot-base`) e **logo** a carregar (Network 200, sem 404 em `img-fundo` / `logo`).

---

## Fase 1 — Reduzir complexidade no código (M)

- [x] **1.1** `vendedor.php`: extrair CSS → `assets/css/vendedor-portal.css`, HTML → `includes/vendedor_body.php`, JS → `assets/js/vendedor-portal.js`; constante `AQV2_VENDEDOR_ASSETS_VER` em `asset_version.php`. **M** *(feito 2026-04-11)*
- [x] **1.2** `dashboard.php` / `dashboard_nivel.php`: CSS/JS externos + HTML → `includes/dashboard_body.php`, `includes/dashboard_nivel_body.php`; `AQV2_DASHBOARD_ASSETS_VER` em `asset_version.php`. **M–L** *(2026-04-11)*
- [x] **1.3** API: router em `api/index.php` usa `require api/action_map.php` (mapa plano `action → ficheiro` em `actions/*.php`, com deteção de duplicados ao carregar). **S–M** *(2026-04-11)*

---

## Fase 2 — Observabilidade e operações (S–M)

- [x] **2.1** `api/health.php`: GET sem sessão — ping MySQL; com `HEALTHCHECK_SECRET` + `?secret=` devolve `mqtt_last_row` (MAX `mcx_leituras.coletado_em`) e estado `jobs.*`. **S** *(2026-04-11)*
- [x] **2.2** Heartbeats em `aq_config` (`hb_cron_alertas`, `hb_coletor_rede`, `hb_mqtt_collector`) via `lib/OpsHeartbeat.php` — escritos ao fim do `cron_alertas.php`, sucesso em `coletor_rede.php`, subscribe + mensagens (≤1/min) em `mqtt_collector.php`. Monitor: URL com `?secret=…&strict=1` → HTTP **503** se `status` ≠ `ok` (jobs stale ou DB falhou). Ajustar limites com `HEALTHCHECK_MAX_*_SEC` no `.env`. **S–M** *(2026-04-11)*
- [x] **2.3** `api/index.php` + `lib/ApiObservability.php`: cabeçalho `X-Request-Id`; em `error_log` uma linha **JSON** por pedido com `status >= 500` ou latência ≥ `API_SLOW_REQUEST_MS` (default 5000). **M** *(2026-04-11)*

---

## Fase 3 — Performance “soft” (M)

- [x] **3.1** `Cache-Control` longo via `.htaccess` em `assets/css/`, `assets/js/`, `js/` (1 ano + `immutable`) e `icons/` (30 dias). **S** *(2026-04-11)*
- [x] **3.2** `api/actions/historico.php` (`consumo_volume`): lookup em `aq_historico_cache` por intervalo `dtini`/`dtfim` (sargável) em vez de `DATE(…)=?`. Script `deploy/sql/fase3-aquaiot-indexes.sql` com índices para `mcx_leituras`, `aq_historico_cache`, `rede_metricas`, `fin_custos`. **M** *(2026-04-11)*
- [x] **3.3** Rate limit mantido em `aq_config`: critério do plano era migrar para Redis **só com evidência de contenção** — sem essa evidência, nada a alterar; monitorizar locks/lentidão em `rl_*` antes de qualquer migração. **M** *(2026-04-11, N/A implementação)*

### C1.1 — Slow query / EXPLAIN (mensal, plano arquitetura)

Rotina sugerida **uma vez por mês** (ou após incidente de lentidão):

1. No MySQL, ativar ou rever o **slow query log** (threshold alinhado ao ambiente, ex. 1–2 s).
2. Extrair as **5 queries mais lentas** do período (por tempo total ou por ocorrências × tempo).
3. Para cada uma: `EXPLAIN` (e `EXPLAIN ANALYZE` se MariaDB/versão suportar) e registar conclusão num ticket ou nota curta.
4. Se faltar índice ou der range scan em tabelas grandes (`mcx_leituras`, `aq_historico_cache`, `rede_metricas`, …): aplicar script em `deploy/sql/` ou equivalente e marcar no checklist.
5. Guardar o ficheiro de slow log agregado (sanitizado) no ticket se útil para auditoria.

Circuit breaker Monitron (chaves `cb_*` em `aq_config`): ver `lib/CircuitBreaker.php` e plano **B1.2** — não apagar essas chaves manualmente salvo diagnóstico.

---

## Fase 4 — Escalabilidade dura (L) — só com gatilho de negócio/infra

- [ ] **4.1** Sessão partilhada (Redis) ou sticky LB. **L**
- [ ] **4.2** Réplica MySQL read-only para relatórios / listagens pesadas. **L**
- [ ] **4.3** Fila (Redis/Rabbit) para e-mail, CSV, chamadas lentas Monitron/MikroTik. **L**
- [ ] **4.4** Testes de integração CI na API (auth + actions críticas). **L**

---

## Referências internas

- Code review API (novas actions): `deploy/concluido/CODE-REVIEW-API.md`
- Concorrência `nivel_historico` / 429: `deploy/concluido/B1-NIVEL-HISTORICO-CONCURRENCY.md`
- Request ID + Nginx: `deploy/concluido/REQUEST-ID-CORRELATION.md`
- Retenção de dados (C1.2): `deploy/pendente/C1-RETENCAO-DADOS.md`, `deploy/sql/c1-retencao-purge-example.sql`
- Sessão multi-nó (D1.3): `deploy/pendente/D1-SESSAO-MULTI-NO.md`
- CSP staging (D2.1): `deploy/pendente/D2-CSP-STAGING.md`
- Endpoints públicos (D2.2): `deploy/concluido/D2-ENDPOINTS-PUBLICOS.md`
- Métricas `aq_config` / B3.1: `deploy/pendente/B3-AQ-CONFIG-METRICS.md`
- Latência por action / F1.2: `deploy/pendente/F1-LATENCY-ACTIONS.md`
- Modelo Git / pastas: `deploy/concluido/GIT-LIMPEZA.md`, `deploy/README.md`
- Nginx prod: `deploy/concluido/PRODUCAO-NGINX-GIT.md` (se existir)
