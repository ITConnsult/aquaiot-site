# AquaIOT — Análise crítica e essencial do projeto

Documento de **visão técnica estratégica** do AquaIOT v2: o que é sólido, o que é **crítico** (risco real se ignorado) e o que é **essencial** (investimento que sustenta o negócio).

**Público:** decisão técnica, priorização de backlog, onboarding de devs.  
**Última revisão:** 2026-06-11  
**Base:** código em produção (`aquaiot.com.br`), homolog (`hmlg.aquaiot.com.br`), documentação em `deploy/`.

---

## 1. Resumo executivo

O AquaIOT **não é um MVP descartável**. É um **produto B2B maduro** em PHP 8 + MySQL, com:

- Portal cliente (dashboard, níveis, histórico, alertas, PWA)
- Painel admin (clientes, contratos, financeiro, orçamentos, chamados, WhatsApp, Instagram, blog, Monitron, rede MikroTik)
- API monolítica com **~271 actions** (`api/action_map.php`)
- Integrações externas críticas: **Monitron**, **Z-API (WhatsApp)**, **Meta (Instagram)**, **MQTT**, **Asaas**, **Claude (IA)**

**Veredito técnico:** a stack **PHP continua adequada** para o core. O maior risco **não é a linguagem** — é **operação** (deploy em duas pastas em prod), **superfície de API** (muitas actions, ficheiros grandes), **cobertura de testes fina** e **dois painéis em paralelo** (legado + piloto AdminLTE só em homolog).

**Prioridade número 1:** confiabilidade de deploy + segurança de borda (webhooks, endpoints públicos) + não aumentar dívida antes do cutover AdminLTE.

---

## 2. Mapa do que existe hoje

### 2.1 Dois repositórios Git

| Repo | Caminho típico | Conteúdo |
|------|----------------|----------|
| **Raiz do site** | `aquaiot.com.br/` ou `hmlg.aquaiot.com.br/` | Landing, `deploy/`, blog estático, assets públicos |
| **App v2** | `…/aquaiot-v2/.git` | Login, admin, API, crons, `lib/` |

Ver: `deploy/README.md`, `deploy/REFERENCIA-PROJETO.md`.

### 2.2 Ambientes

| | Homolog | Produção |
|---|---------|----------|
| URL app | `https://hmlg.aquaiot.com.br/aquaiot-v2/` | `https://aquaiot.com.br/aquaiot-v2/` |
| BD | `itconn13_aquaiot_hmlg` (isolada) | BD produção |
| Admin piloto LTE | `admin_lte.php` (ativo após login) | ❌ só `admin.php` legado |
| Git = docroot | ✅ mesmo path (`public/aquaiot-v2/`) | ⚠️ **Git ≠ docroot** (ver §4.1) |

### 2.3 Arquitectura em uma frase

**Monólito PHP** com front controller (`api/index.php`), sessão cookie `aqsid`, autorização em camadas (admin → perfil por sistema → plano → ACL painel limitado), e jobs CLI (MQTT, alertas, Instagram).

---

## 3. Pontos fortes (manter e proteger)

Estes são **ativos** — não devem ser sacrificados numa reescrita ou refactor agressivo.

| Área | O que já está bem | Onde |
|------|-------------------|------|
| **Roteamento API** | Mapa centralizado, grupos por domínio, teste de duplicados | `api/action_map.php`, `action_groups/` |
| **Segurança base** | CSRF em POST, sessão segura, `password_verify`, rate limit login | `api/index.php`, `auth.php` |
| **Autorização** | Admin + perfis + planos + demo read-only + ACL colaborador | `api/index.php`, `AdminPainelAcl.php` |
| **Observabilidade** | Request ID, health com `strict=1`, heartbeats de crons | `ApiObservability.php`, `health.php`, `OpsHeartbeat.php` |
| **Integrações** | Adapters (WhatsApp factory, Monitron auth, IG token crypto) | `lib/WhatsApp/`, `lib/MonitronAuth.php`, `lib/Instagram/` |
| **Documentação ops** | Deploy, Nginx, health, Z-API, WireGuard, logrotate | `deploy/concluido/` |
| **Homolog isolado** | Clone Git + BD própria desde 2026 | `ADMINLTE4-PILOTO-HOMOLOG.md` |
| **QA piloto LTE** | Smoke automático 111 checks nas 19 abas | `tests/AdminLteTabsSmoke.php`, `QA-ADMINLTE-HOMOLOG.md` |
| **Plano segurança 30/60/90** | Hotfixes IP/CORS/CSRF contacto já entregues | `PLANO-FECHADO-30-60-90-SEGURANCA-ROBUSTEZ.md` |

---

## 4. Crítico — riscos que exigem atenção

> **Crítico** = se falhar, há impacto em **segurança**, **receita**, **dados de clientes** ou **percepção de produto** (painel em branco, dados errados, deploy silencioso).

### 4.1 Deploy produção: Git ≠ URL servida

**Problema:** em produção, `git pull` faz-se em `public_html/aquaiot-v2/`, mas o Nginx serve `public_html/public/aquaiot-v2/`. Sem symlink ou `rsync` pós-pull, **produção fica desactualizada** enquanto a equipa acredita que deployou.

**Evidência:** `deploy/concluido/PRODUCAO-NGINX-GIT.md`.

**Acção obrigatória:** symlink (opção A) ou script de deploy único (opção B) + smoke na **URL pública** (`AQ_SMOKE_BASE_URL=https://aquaiot.com.br/aquaiot-v2`).

**Severidade:** 🔴 Alta

---

### 4.2 Superfície API enorme (~271 actions)

**Problema:** um único router (`api/index.php`) encaminha para dezenas de ficheiros em `api/actions/`. Muitos ficheiros têm **centenas a quase 2000 linhas** (ex.: `whatsapp_inbox.php` ~1966, `instagram_social.php` ~1051). Um `require_perm` ou `require_admin` em falta num branch novo = **bypass de autorização**.

**Acção:** checklist obrigatório em toda PR (`CODE-REVIEW-API.md`); smoke de negação (cliente não acede `admin_*`); auditoria periódica dos ficheiros mistos (`chamados`, `rede`, `orcamento`).

**Severidade:** 🔴 Alta

---

### 4.3 Webhook WhatsApp com secret opcional

**Problema:** `wa_zapi_webhook` está na lista CSRF-exempt. O secret `ZAPI_WEBHOOK_SECRET` só valida **se estiver definido** — se vazio, qualquer POST pode injectar eventos na inbox.

```php
// api/actions/whatsapp_inbox.php — secret só aplicado quando configurado
if ($cfgSecret !== '') { ... hash_equals ... }
```

**Acção:** tornar `ZAPI_WEBHOOK_SECRET` **obrigatório em produção**; rejeitar webhook se ausente; documentar no `.env.example`.

**Severidade:** 🔴 Alta

---

### 4.4 Endpoints públicos sem CSRF (superfície em crescimento)

**POSTs isentos de CSRF hoje:**

`login`, `esqueci_senha`, `redefinir_senha`, `orc_aprovacao_*`, `prop_*`, `wa_zapi_webhook`, `ig_oauth_callback`

**Problema:** `deploy/concluido/D2-ENDPOINTS-PUBLICOS.md` **desactualizado** face ao código — aumenta risco de review incompleto em novas features.

**Acção:** actualizar D2; cada novo endpoint público exige threat model (rate limit, token, assinatura).

**Severidade:** 🟠 Média-alta

---

### 4.5 Monitron como dependência única de telemetria

**Problema:** status, config, histórico e painel dependem da API Monitron + token em `aq_config`. Token expirado ou circuit breaker aberto → dashboards vazios (incidente recente em homolog).

**Acção:** política de refresh de token (já melhorada em homolog em `MonitronAuth.php`); **propagar fix para produção**; alertas em `admin_monitron_api_health` / Uptime Kuma.

**Severidade:** 🔴 Alta (core do produto)

---

### 4.6 Dois painéis admin (legado + LTE)

**Problema:** homolog evolui em `admin_lte.php` (~3400 linhas); produção em `admin.php` + `admin-main.js` (~3850 linhas). Dupla manutenção, drift de features (ex.: Blog, links dashboard), merge doloroso no cutover.

**Acção:** roadmap de cutover em `ADMINLTE4-PILOTO-HOMOLOG.md`; não adicionar features só no legado; data-alvo para produção.

**Severidade:** 🟠 Média-alta (custo e risco de regressão)

---

### 4.7 Sessões PHP em ficheiro (escala horizontal)

**Problema:** sem Redis/database sessions, **dois nós PHP** sem sticky session quebram login. Hoje provavelmente single-node — aceitável até crescer.

**Acção:** documentado em `D1-SESSAO-MULTI-NO.md`; adiar até haver 2º servidor; não bloquear cutover LTE.

**Severidade:** 🟡 Média (futuro)

---

### 4.8 Rate limit em MySQL (`aq_config`)

**Problema:** `rl_check()` grava contadores na BD. Sob ataque ou pico, contention em `aq_config` (partilhada com tokens Monitron, heartbeats, regras WA).

**Acção:** métricas (`B3-AQ-CONFIG-METRICS.md`); migrar para Redis só com evidência.

**Severidade:** 🟡 Média

---

### 4.9 Testes automatizados finos

**Problema:** existem smoke, 3 testes unitários e QA LTE em homolog — **não há** testes de permissão, plano, Monitron, WA, IG, financeiro. CI workflow referenciado no plano 30/60/90 **não está** no workspace (` .github/workflows/` ausente).

**Acção:** quality gate local (`ci-quality-gate.sh`); expandir `ApiContractSmoke` com credenciais admin; activar CI no remote se usar GitHub.

**Severidade:** 🟠 Média-alta

---

### 4.10 Migrações SQL manuais

**Problema:** `deploy/sql/*.sql` + runners pontuais; sem tabela de versão. Homolog/prod podem divergir (ex.: `lib/Seo/*` faltava em homolog).

**Acção:** checklist pós-migração nos dois ambientes; considerar tabela `schema_migrations` simples.

**Severidade:** 🟠 Média-alta

---

### 4.11 MQTT collector como processo longo

**Problema:** `mqtt_collector.php` é SPOF para ingest MCX/MDR. Sem Supervisor confirmado em todos os ambientes, queda silenciosa.

**Acção:** `deploy/concluido/SUPERVISOR-MQTT.md`; heartbeat `hb_mqtt_collector` no health `strict=1`.

**Severidade:** 🟠 Média-alta (clientes com MCX)

---

### 4.12 Segredos no filesystem

**Problema:** `.env`, JSON Google Search Console, chaves VAPID/Meta — dependem de Nginx não expor `private/`.

**Acção:** auditar `open_basedir`; nunca commitar; rotação documentada.

**Severidade:** 🟠 Média-alta

---

## 5. Essencial — o que sustenta o negócio

> **Essencial** = não é só “bom ter” — é o que **clientes pagam**, **operação diária** e **crescimento** dependem.

### 5.1 Núcleo IoT / condomínio

| Capacidade | Porquê é essencial |
|------------|-------------------|
| Ligação Monitron (status, nível, consumo, eventos) | Valor central do produto |
| Alertas + cron + WhatsApp | Retenção e reacção a incidentes |
| Planos e perfis por sistema | Modelo comercial e multi-utilizador |
| Dashboard cliente + PWA | Experiência do morador/síndico |

**Ficheiros-chave:** `client.php`, `cron_alertas.php`, `lib/WhatsApp/WhatsAppAlertService.php`, `dashboard.php` / `dashboard_lte.php`.

---

### 5.2 Operação comercial interna

| Capacidade | Porquê é essencial |
|------------|-------------------|
| Contratos / condomínios / bombas QR | Ciclo de vida do cliente |
| Financeiro + Asaas | Receita recorrente |
| Orçamento + proposta comercial IA | Vendas B2B |
| Chamados | Suporte pós-venda |

**Risco se negligenciar:** equipa comercial volta a planilhas; perda de rastreabilidade.

---

### 5.3 Canais de aquisição e suporte

| Canal | Estado | Essencial porque |
|-------|--------|------------------|
| WhatsApp Inbox | MVP em produção | Atendimento e vendas |
| Instagram | MVP; App Review pendente | Marketing B2B |
| Blog IA + SEO/GSC | Activo | Tráfego orgânico |
| Landing + contacto | Activo | Conversão |

---

### 5.4 Infra mínima de confiança

| Prática | Referência |
|---------|------------|
| Healthcheck monitorizado | `MONITOR-HEALTH.md`, `health.php?strict=1` |
| Smoke pós-deploy | `smoke-api.sh`, `smoke-admin-lte.sh` |
| Logrotate | `deploy/logrotate.d/aquaiot-v2.conf` |
| Backup BD | Fora do repo — **confirmar rotina no servidor** |

---

### 5.5 Roadmap estratégico visível (ainda não implementado)

| Iniciativa | Documento | Impacto |
|------------|-----------|---------|
| **API parceiros M2M** (`/api/v1/`, API keys) | `API-PARCEIROS-EQUIPAMENTOS.md` | Novos equipamentos / integradores |
| **Cutover AdminLTE** | `ADMINLTE4-PILOTO-HOMOLOG.md` | UX admin moderna, menos dívida JS |
| **Retenção de dados** | `C1-RETENCAO-DADOS.md` | Compliance e custo BD |

A API parceiros é **essencial para escala de hardware**, mas **não substitui** estabilizar o core actual.

---

## 6. Dívida técnica — onde está concentrada

| Hotspot | Linhas (ordem) | Recomendação |
|---------|----------------|--------------|
| `assets/js/admin-main.js` | ~3 849 | Congelar após cutover LTE; não expandir |
| `admin_lte.php` (homolog) | ~3 400 | Fase B: partials + CSS externo |
| `dashboard.php` | ~2 966 | Migrar para `dashboard_lte` antes cutover |
| `includes/admin_modals.php` | ~2 437 | Partir por domínio |
| `api/actions/whatsapp_inbox.php` | ~1 966 | Extrair webhook + regras para classes |
| `config.php` | ~184 | Deixar só bootstrap; mover helpers |
| `api/actions/*.php` vários | 600–1 050 | Services em `lib/` por domínio |

**Regra:** nova lógica em **`lib/{Dominio}/`** + action fina; não acrescentar 200 linhas a ficheiros já gigantes.

---

## 7. Segurança — quadro resumido

| Controlo | Estado | Gap |
|----------|--------|-----|
| Autenticação sessão | ✅ Sólido | Multi-nó futuro |
| CSRF API | ✅ Maioria POST | Lista pública a manter |
| CORS fixo | ✅ Prod/homolog | Novo domínio = actualizar lista |
| Rate limit | ✅ MySQL | Escalabilidade |
| CSP | ⚠️ Report-Only homolog | Produção sem enforce |
| Webhook WA | ⚠️ Secret opcional | **Corrigir** |
| Health secret | ✅ | Monitor externo pendente (A2.1) |
| API keys parceiros | ❌ Não existe | Roadmap F1 |

---

## 8. Prioridades recomendadas (ordem de execução)

### Imediato (0–2 semanas)

1. **Deploy produção fiável** — symlink ou `rsync` + smoke na URL servida  
2. **`ZAPI_WEBHOOK_SECRET` obrigatório** em produção  
3. **Propagar `MonitronAuth.php`** (retry 401, não reutilizar token morto) para produção  
4. **Actualizar `D2-ENDPOINTS-PUBLICOS.md`**  
5. **Completar checklist pós-deploy** (`CHECKLIST-MELHORIAS.md` §0.3) com credenciais reais  
6. **Monitor externo** em `health.php?secret=&strict=1`  

### Curto prazo (2–6 semanas)

7. **Regressão browser** IG / Orçamento / WA no LTE (`QA-ADMINLTE-HOMOLOG.md` § manual)  
8. **Plano de data** cutover AdminLTE → produção  
9. **Expandir smoke API** — admin login, negação `admin_clientes` para cliente, 1 fluxo `require_plano`  
10. **Alinhar paths** `ci-quality-gate.sh` vs `smoke-api.sh` (mesma árvore física)  
11. **Confirmar Supervisor** MQTT + alertas em prod  

### Médio prazo (1–3 meses)

12. **Extrair `TelemetryService`** — prepara API parceiros e reduz duplicação  
13. **Fase F1 API parceiros** — SQL + auth M2M + leitura telemetria  
14. **Self-host AdminLTE** (eliminar CDN) antes cutover prod  
15. **Política retenção** (`C1`) — decisão de negócio + script  

### Evitar (anti-prioridades)

- ❌ Reescrita em Ruby/Node do painel inteiro  
- ❌ Novas features grandes só em `admin-main.js` legado  
- ❌ Novas actions sem passar `CODE-REVIEW-API.md`  
- ❌ Deploy só `git pull` em prod sem sync para `public/aquaiot-v2`  

---

## 9. Matriz impacto × esforço

```
                    ESFORÇO BAIXO          ESFORÇO ALTO
                 ┌─────────────────────┬─────────────────────┐
 IMPACTO ALTO    │ Webhook secret      │ Cutover AdminLTE    │
                 │ Smoke URL servida   │ API parceiros F1    │
                 │ MonitronAuth prod   │ TelemetryService    │
                 │ D2 doc update       │                     │
                 ├─────────────────────┼─────────────────────┤
 IMPACTO MÉDIO   │ Health monitor      │ Partir whatsapp_    │
                 │ CI secrets          │   inbox.php           │
                 │ schema_migrations   │ CSP enforce prod    │
                 └─────────────────────┴─────────────────────┘
```

**Quick wins:** coluna esquerda superior.

---

## 10. Decisão de stack (PHP)

| Pergunta | Resposta para o AquaIOT |
|----------|-------------------------|
| PHP é adequado? | **Sim** para continuar — domínio já implementado |
| Quando mudar linguagem? | Só com **rewrite financiado** ou equipa que não mantém PHP |
| O que extrair para outra stack? | MQTT gateway, filas pesadas, ML — **serviços laterais**, não o monólito |

---

## 11. Referências cruzadas

| Tema | Documento |
|------|-----------|
| Índice mestre | `deploy/REFERENCIA-PROJETO.md` |
| Deploy / Git | `deploy/README.md`, `deploy/concluido/PRODUCAO-NGINX-GIT.md` |
| Segurança 30/60/90 | `deploy/pendente/PLANO-FECHADO-30-60-90-SEGURANCA-ROBUSTEZ.md` |
| Arquitectura backlog | `deploy/pendente/PLANO-ACAO-ARQUITETURA.md` |
| AdminLTE piloto | `deploy/pendente/ADMINLTE4-PILOTO-HOMOLOG.md` |
| QA abas LTE | `deploy/pendente/QA-ADMINLTE-HOMOLOG.md` |
| API parceiros | `deploy/pendente/API-PARCEIROS-EQUIPAMENTOS.md` |
| Review nova action | `deploy/concluido/CODE-REVIEW-API.md` |
| Endpoints públicos | `deploy/concluido/D2-ENDPOINTS-PUBLICOS.md` |

---

## 12. Conclusão

O AquaIOT tem **base técnica sólida** para um SaaS B2B de IoT hidráulico: autorização em camadas, integrações reais, documentação operacional acima da média e homolog isolado.

Os pontos **críticos** concentram-se em **operação e borda** (deploy duplo em prod, webhooks, superfície API), não na escolha de PHP.

Os pontos **essenciais** para o negócio são **Monitron + alertas**, **operação comercial** (contratos/financeiro/orçamento), **WhatsApp** e o **caminho para cutover LTE** sem perpetuar dois painéis.

**Próximo passo sugerido:** executar os 6 itens da secção 8 (Imediato) antes de abrir Fase F1 da API parceiros ou novas features grandes no admin.

---

*Status: documento vivo — actualizar após cutover LTE, lançamento API parceiros ou mudança de infra.*
