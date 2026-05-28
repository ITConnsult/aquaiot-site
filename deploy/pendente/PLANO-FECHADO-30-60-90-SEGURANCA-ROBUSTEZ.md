# Plano Fechado 30/60/90 — Seguranca, Robustez e Crescimento

Este plano transforma o diagnostico tecnico em execucao com criterios de aceite objetivos.
Escopo: landing (`public_html/`) + app v2 (`public_html/aquaiot-v2/`) + operacao/deploy.

## Objetivos

- Reduzir risco de seguranca exploravel na borda web e API.
- Aumentar confiabilidade de deploy e mudancas sem regressao.
- Preparar base para crescimento de equipe e de carga.

## Janela 0-7 dias (hotfix)

### 1) Trust boundary de IP (proxy)
- **Status:** concluido
- **Arquivos:**
  - `public_html/includes/request_real_ip.php`
  - `public_html/aquaiot-v2/api/index.php`
- **Entrega:** aceitar `CF-Connecting-IP`, `X-Real-IP` e `X-Forwarded-For` somente quando `REMOTE_ADDR` estiver em proxy confiavel (`TRUSTED_PROXY_CIDRS`).
- **Criterio de aceite:**
  - Sem proxy confiavel, API usa apenas `REMOTE_ADDR`.
  - Com proxy confiavel, API usa IP real de header valido.
  - Valor invalido de header nao derruba request.

### 2) CORS separado por ambiente
- **Status:** concluido
- **Arquivo:** `public_html/aquaiot-v2/api/index.php`
- **Entrega:** manter `localhost` apenas em `APP_ENV=development`.
- **Criterio de aceite:** em producao/homolog, origem de dev nao recebe `Access-Control-Allow-Origin`.

### 3) Sanitizacao de erros internos
- **Status:** concluido (rede, orcamento, admin perfis)
- **Arquivos:**
  - `public_html/aquaiot-v2/api/actions/rede.php`
  - `public_html/aquaiot-v2/api/actions/orcamento.php`
  - `public_html/aquaiot-v2/api/actions/admin_sistemas.php` (`admin_perfil_salvar`)
- **Entrega:** remover `getMessage()` das respostas ao cliente em erros 5xx; manter detalhe no `error_log`.
- **Criterio de aceite:** respostas 5xx retornam mensagem generica e log interno contem contexto.

### 4) Endurecimento do formulario de contato
- **Status:** concluido
- **Arquivos:**
  - `public_html/index.php`
  - `public_html/includes/landing_contato.php`
  - `public_html/js/landing.js`
  - `public_html/public/js/landing.js`
  - `public_html/contact/send.php`
- **Entrega:** token CSRF de sessao no front e validacao no backend; bloqueio de requests sem `Origin/Referer` em ambiente nao-dev.
- **Criterio de aceite:**
  - Submissao legitima do formulario funciona.
  - Requisicao sem token ou token invalido retorna 403.
  - `Origin`/`Referer` invalidos retornam 403.

### 5) Saidas da semana 1
- Checklist de variaveis de ambiente aplicado:
  - `APP_ENV`
  - `TRUSTED_PROXY_CIDRS` (CIDRs do proxy/CDN da infraestrutura)
- Validacao manual:
  - [x] login/logout API (smoke parcial)
  - [x] envio de contato (IP real validado)
  - [x] acoes principais do modulo rede/orcamento (sem vazamento de excecao em 5xx)
  - [x] healthcheck consistente (`api/health.php` + `strict=1`)
  - [x] documentacao operacional criada: `deploy/concluido/CHECKLIST-POS-AJUSTES-SEGURANCA.md`

---

## Janela 30 dias (estabilizacao)

### 1) Quality gate minimo de CI
- **Entrega:** pipeline com lint PHP, smoke API e validacao de rotas duplicadas.
- **Arquivos alvo:**
  - `public_html/aquaiot-v2/tests/ApiContractSmoke.php`
  - `deploy/scripts/smoke-api.sh`
- **Status:** concluido (gate local sem URL; CI exige segredo; PHPUnit apos `composer install` no job)
- **Implementado nesta fase:**
  - script `deploy/scripts/ci-quality-gate.sh` (lint PHP + validacao do `action_map` + smoke health quando `AQ_SMOKE_BASE_URL` definido; em `GITHUB_ACTIONS` sem URL falha)
  - workflow `.github/workflows/quality-gate.yml` (PR/push em `develop`; passo Composer em `public_html/aquaiot-v2` para instalar PHPUnit)
  - segredos esperados no CI: `AQ_SMOKE_BASE_URL`, `AQ_SMOKE_HEALTHCHECK_SECRET` (opcional)
- **Criterio de aceite:** merge bloqueado quando smoke falhar.

### Backlog (observabilidade externa)

- **Uptime Kuma (open source/self-hosted):** manter como item recomendado, não bloqueante nesta fase.
- **Quando ativar:** após disponibilidade de host para monitoramento externo.
- **URL alvo:** `.../api/health.php?secret=...&strict=1`.
- **Resultado esperado:** alerta automático em `HTTP 503` para degradação de jobs/DB.

### 2) Healthcheck consistente
- **Entrega:** alinhar codigo e docs para endpoint de health unico.
- **Status:** concluido (documentação + smoke; URL estável `api/health.php`)
- **Arquivos alvo:**
  - `deploy/concluido/MONITOR-HEALTH.md`
  - `deploy/concluido/D2-ENDPOINTS-PUBLICOS.md`
  - `public_html/aquaiot-v2/tests/ApiContractSmoke.php`
- **Criterio de aceite:** monitor externo e smoke usam URL existente e estavel.

### 3) Reducao de hotspots
- **Entrega:** extrair blocos de infraestrutura de `config.php` para `lib/*` por responsabilidade.
- **Arquivo alvo:** `public_html/aquaiot-v2/config.php`
- **Status:** concluido para a fase atual (`config.php` ~180 linhas: defines + wrappers; lógica em `lib/*`)
- **Implementado nesta fase:**
  - extração do bloco de autenticação/request Monitron para `public_html/aquaiot-v2/lib/MonitronAuth.php`
  - extração do bloco de auditoria para `public_html/aquaiot-v2/lib/AuditLog.php`
  - extração do bloco de envio de e-mail para `public_html/aquaiot-v2/lib/Mailer.php`
  - extração do helper de causa offline para `public_html/aquaiot-v2/lib/OfflineCauseHelper.php`
  - `.env`/PDO/Anthropic/resumo mensal (cache + MCX) em `lib/ConfigEnvLoader.php`, `DbFactory.php`, `ClaudeAnthropicHttp.php`, `ClaudeJsonParser.php`, `ClaudeAnalysis.php`, `MonthlyStatsMath.php`, `ResumoMensalHistoricoCache.php`, `ResumoMensalMcx.php`
  - `config.php` mantido com wrappers compatíveis (`sendMail`, `monitron`, `monitron_token`, `monitron_token_cli`, `compute_resumo_mensal`, `compute_resumo_mensal_mcx`, funções Claude)
- **Criterio de aceite:** reduzir acoplamento e manter comportamento sem regressao.

### 4) Hardening de politica web
- **Entrega:** plano de CSP em `Report-Only` e depois enforce.
- **Status:** Report-Only ativo em staging/homolog ou com `CSP_REPORT_ONLY=1` (ver `lib/SecurityHeaders.php` + `deploy/pendente/D2-CSP-STAGING.md`).
- **Criterio de aceite:** sem quebra de jornada critica (landing, login, dashboard).

---

## Janela 60 dias (modularizacao)

### 1) Modularizacao da API por contexto
- **Entrega:** organizar actions por dominio com fronteiras mais claras (Auth, Alertas, Financeiro, Rede, Orcamento).
- **Arquivo alvo:** `public_html/aquaiot-v2/api/action_map.php`
- **Status:** iniciado (action map modular em `api/action_groups/*.php`, mantendo mapa plano compatível)
- **Implementado nesta fase:**
  - `api/action_groups/00-core.php`, `10-admin.php`, `20-ops.php`, `30-business.php`
  - `action_map.php` carrega módulos por `glob()` e valida duplicidade de módulo/ação
- **Criterio de aceite:** novas actions entram por modulo com checklist de seguranca.

### 2) Testes automatizados por risco
- **Entrega:** iniciar suite formal (PHPUnit/Pest) para fluxos criticos.
- **Status:** iniciado (smoke fortalecido + base PHPUnit unitária em `tests/unit`)
- **Criterio de aceite:** cobertura minima para auth, permissao e escrita de dados.

### 3) Observabilidade de latencia/erros por action
- **Entrega:** dashboard p95, erro por endpoint e correlacao por request id.
- **Status:** parcial — `X-Request-Id` + JSON em `error_log` (5xx e lentidao total) ja existiam; acrescentada **amostragem** de pedidos lentos por `action` (limiar e taxa por env, ver `lib/ApiObservability.php` e `deploy/pendente/F1-LATENCY-ACTIONS.md`). Dashboard p95 continua backlog/ferramenta externa.
- **Criterio de aceite:** incidentes com RCA em tempo menor.

---

## Janela 90 dias (escala)

### 1) Estado operacional fora de banco primario
- **Entrega:** estudar e iniciar migracao de `rl_*`/heartbeat para Redis (ou cache dedicado).
- **Criterio de aceite:** reduzir contencao em `aq_config` sob concorrencia.

### 2) Deploy com gates obrigatorios
- **Entrega:** fluxo de release com checklist automatico e smoke pos-deploy.
- **Criterio de aceite:** deploy sem validacao deixa de ser permitido.

### 3) Resiliencia de servicos externos
- **Entrega:** padronizar timeout/retry/circuit breaker por integracao critica.
- **Criterio de aceite:** falha externa nao derruba jornada principal.

---

## Responsabilidades sugeridas

- **Backend/API:** hardening de borda, sanitizacao de erro, testes e modularizacao.
- **Frontend/Landing:** CSRF/captcha/UX de erro e compatibilidade de CSP.
- **DevOps/Ops:** variaveis de ambiente, proxy trust list, CI e monitoramento.

## Riscos e dependencias

- Sem `TRUSTED_PROXY_CIDRS` correto, o sistema pode registrar IP do proxy em vez do cliente.
- Endurecimento de origem em contato pode bloquear trafego de ferramentas antigas; validar analytics e automacoes.
- CSP exige inventario de scripts inline antes de modo enforce.
